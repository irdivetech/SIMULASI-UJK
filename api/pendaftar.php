<?php
// api/pendaftar.php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

/**
 * Kirim respons JSON dan hentikan eksekusi.
 */
function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Baca body JSON dari request.
 */
function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return $_POST;
    }

    $decoded = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
        jsonResponse(400, ['ok' => false, 'message' => 'Format data JSON tidak valid.']);
    }

    return $decoded;
}

/**
 * Ubah baris tabel pendaftar ke format respons konsisten.
 */
function formatStudentRow(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'code' => $row['kode_pendaftaran'],
        'name' => $row['nama'],
        'address' => $row['alamat'],
        'birthDate' => $row['tanggal_lahir'],
        'major' => $row['kejuruan'],
        'status' => $row['status'],
        'createdAt' => $row['created_at'],
        'updatedAt' => $row['updated_at'],
    ];
}

/**
 * Validasi input data pendaftar untuk create dan update.
 */
function validateStudentPayload(array $input, bool $requireStatus = false): array
{
    $name = trim((string) ($input['name'] ?? ''));
    $address = trim((string) ($input['address'] ?? ''));
    $birthDate = trim((string) ($input['birthDate'] ?? ''));
    $major = trim((string) ($input['major'] ?? ''));
    $status = trim((string) ($input['status'] ?? 'Menunggu'));

    $errors = [];

    if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
        $errors['name'] = 'Nama lengkap harus 3 sampai 100 karakter.';
    }

    if (mb_strlen($address) < 8 || mb_strlen($address) > 500) {
        $errors['address'] = 'Alamat harus 8 sampai 500 karakter.';
    }

    $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $birthDate);
    $today = new DateTimeImmutable('today');
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $birthDate) {
        $errors['birthDate'] = 'Format tanggal lahir tidak valid.';
    } elseif ($parsedDate > $today) {
        $errors['birthDate'] = 'Tanggal lahir tidak boleh melebihi hari ini.';
    }

    if ($major === '' || mb_strlen($major) > 150) {
        $errors['major'] = 'Pilihan kejuruan SMK wajib diisi (maksimal 150 karakter).';
    }

    $allowedStatuses = ['Menunggu', 'Diterima', 'Ditolak'];
    if ($requireStatus && !in_array($status, $allowedStatuses, true)) {
        $errors['status'] = 'Status pendaftaran tidak valid.';
    }

    if ($errors !== []) {
        jsonResponse(422, [
            'ok' => false,
            'message' => reset($errors),
            'errors' => $errors,
        ]);
    }

    return [
        'name' => $name,
        'address' => $address,
        'birthDate' => $birthDate,
        'major' => $major,
        'status' => in_array($status, $allowedStatuses, true) ? $status : 'Menunggu',
    ];
}

/**
 * Buat kode pendaftaran unik REG-YYYY-XXXX berdasarkan nomor terbesar di database.
 */
function generateRegistrationCode(PDO $pdo): string
{
    $year = date('Y');
    $prefix = "REG-{$year}-";

    $stmt = $pdo->prepare(
        'SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(kode_pendaftaran, "-", -1) AS UNSIGNED)), 0) AS max_num
         FROM pendaftar
         WHERE kode_pendaftaran LIKE :prefix
         FOR UPDATE'
    );
    $stmt->execute([':prefix' => $prefix . '%']);
    $maxNumber = (int) $stmt->fetchColumn();

    return sprintf('%s%04d', $prefix, $maxNumber + 1);
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$body = in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) ? getJsonBody() : [];

if ($method === 'POST' && isset($body['_method'])) {
    $method = strtoupper((string) $body['_method']);
}

try {
    if ($method === 'GET') {
        $stmt = $pdo->query(
            'SELECT id, kode_pendaftaran, nama, alamat, tanggal_lahir, kejuruan, status, created_at, updated_at
             FROM pendaftar
             ORDER BY created_at DESC, id DESC'
        );
        $rows = array_map('formatStudentRow', $stmt->fetchAll());
        jsonResponse(200, ['ok' => true, 'data' => $rows]);
    }

    if ($method === 'POST') {
        $data = validateStudentPayload($body, false);

        $pdo->beginTransaction();
        $code = generateRegistrationCode($pdo);

        $insert = $pdo->prepare(
            'INSERT INTO pendaftar (kode_pendaftaran, nama, alamat, tanggal_lahir, kejuruan, status)
             VALUES (:kode, :nama, :alamat, :tanggal_lahir, :kejuruan, :status)'
        );
        $insert->execute([
            ':kode' => $code,
            ':nama' => $data['name'],
            ':alamat' => $data['address'],
            ':tanggal_lahir' => $data['birthDate'],
            ':kejuruan' => $data['major'],
            ':status' => 'Menunggu',
        ]);

        $newId = (int) $pdo->lastInsertId();
        $pdo->commit();

        $fetch = $pdo->prepare('SELECT * FROM pendaftar WHERE id = :id');
        $fetch->execute([':id' => $newId]);
        $created = $fetch->fetch();

        jsonResponse(201, [
            'ok' => true,
            'message' => 'Pendaftaran berhasil disimpan ke database.',
            'data' => formatStudentRow($created),
        ]);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $id = (int) ($body['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(400, ['ok' => false, 'message' => 'ID pendaftar tidak valid.']);
        }

        $exists = $pdo->prepare('SELECT * FROM pendaftar WHERE id = :id');
        $exists->execute([':id' => $id]);
        $current = $exists->fetch();
        if (!$current) {
            jsonResponse(404, ['ok' => false, 'message' => 'Data pendaftar tidak ditemukan.']);
        }

        // Izinkan update seluruh data atau hanya kolom yang dikirim.
        $merged = [
            'name' => $body['name'] ?? $current['nama'],
            'address' => $body['address'] ?? $current['alamat'],
            'birthDate' => $body['birthDate'] ?? $current['tanggal_lahir'],
            'major' => $body['major'] ?? $current['kejuruan'],
            'status' => $body['status'] ?? $current['status'],
        ];
        $data = validateStudentPayload($merged, true);

        $update = $pdo->prepare(
            'UPDATE pendaftar
             SET nama = :nama,
                 alamat = :alamat,
                 tanggal_lahir = :tanggal_lahir,
                 kejuruan = :kejuruan,
                 status = :status
             WHERE id = :id'
        );
        $update->execute([
            ':nama' => $data['name'],
            ':alamat' => $data['address'],
            ':tanggal_lahir' => $data['birthDate'],
            ':kejuruan' => $data['major'],
            ':status' => $data['status'],
            ':id' => $id,
        ]);

        $fetch = $pdo->prepare('SELECT * FROM pendaftar WHERE id = :id');
        $fetch->execute([':id' => $id]);
        $updated = $fetch->fetch();

        jsonResponse(200, [
            'ok' => true,
            'message' => 'Data pendaftar berhasil diperbarui.',
            'data' => formatStudentRow($updated),
        ]);
    }

    if ($method === 'DELETE') {
        $id = (int) ($_GET['id'] ?? $body['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(400, ['ok' => false, 'message' => 'ID pendaftar tidak valid.']);
        }

        $delete = $pdo->prepare('DELETE FROM pendaftar WHERE id = :id');
        $delete->execute([':id' => $id]);

        if ($delete->rowCount() === 0) {
            jsonResponse(404, ['ok' => false, 'message' => 'Data pendaftar tidak ditemukan.']);
        }

        jsonResponse(200, [
            'ok' => true,
            'message' => 'Data pendaftar berhasil dihapus.',
        ]);
    }

    jsonResponse(405, ['ok' => false, 'message' => 'Metode request tidak didukung.']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('EduSiswa API Error: ' . $e->getMessage());
    jsonResponse(500, ['ok' => false, 'message' => 'Terjadi kesalahan pada server database.']);
}
