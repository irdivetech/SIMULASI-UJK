/*
 * Data & API layer terhubung ke database MySQL via api/pendaftar.php.
 */
(function () {
  "use strict";

  const API_URL = "api/pendaftar.php";

  const MAJORS = [
    "RPL (Rekayasa Perangkat Lunak)",
    "PPLG (Pengembangan Perangkat Lunak dan Gim)",
    "TKJ (Teknik Komputer dan Jaringan)",
    "TJKT (Teknik Jaringan Komputer dan Telekomunikasi)",
    "Multimedia",
    "DKV (Desain Komunikasi Visual)",
    "TKR (Teknik Kendaraan Ringan)",
    "TBSM (Teknik Bisnis Sepeda Motor)",
    "TITL (Teknik Instalasi Tenaga Listrik)",
    "TAV (Teknik Audio Video)",
    "TP (Teknik Pemesinan)",
    "AKL (Akuntansi dan Keuangan Lembaga)",
    "MPLB (Manajemen Perkantoran dan Layanan Bisnis)",
    "Pemasaran",
    "Kuliner",
    "Busana",
    "Perhotelan",
    "Usaha Layanan Pariwisata",
    "Farmasi Klinis dan Komunitas",
    "Keperawatan"
  ];

  async function request(url, options) {
    const response = await fetch(url, {
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json"
      },
      ...options
    });

    let payload = null;
    try {
      payload = await response.json();
    } catch (error) {
      throw new Error("Respons server tidak valid.");
    }

    if (!response.ok || !payload || !payload.ok) {
      const err = new Error((payload && payload.message) || "Permintaan gagal diproses.");
      err.errors = (payload && payload.errors) || {};
      throw err;
    }

    return payload;
  }

  async function fetchStudents() {
    const payload = await request(API_URL, { method: "GET" });
    return Array.isArray(payload.data) ? payload.data : [];
  }

  async function createStudent(studentData) {
    const payload = await request(API_URL, {
      method: "POST",
      body: JSON.stringify(studentData)
    });
    return payload.data;
  }

  async function updateStudent(id, studentData) {
    const payload = await request(API_URL, {
      method: "PUT",
      body: JSON.stringify({ id, ...studentData })
    });
    return payload.data;
  }

  async function deleteStudent(id) {
    return request(`${API_URL}?id=${encodeURIComponent(id)}`, {
      method: "DELETE"
    });
  }

  function validateStudentInput({ name, address, birthDate, major }) {
    const errors = {};
    const trimmedName = String(name || "").trim();
    const trimmedAddress = String(address || "").trim();
    const trimmedMajor = String(major || "").trim();
    const dateValue = String(birthDate || "").trim();

    if (trimmedName.length < 3 || trimmedName.length > 100) {
      errors.name = "Nama lengkap minimal 3 karakter (maksimal 100 karakter).";
    }
    if (trimmedAddress.length < 8 || trimmedAddress.length > 500) {
      errors.address = "Alamat perlu diisi dengan lebih lengkap (minimal 8 karakter).";
    }
    if (!dateValue) {
      errors.birthDate = "Tanggal lahir wajib diisi.";
    } else {
      const parsed = new Date(`${dateValue}T00:00:00`);
      const today = new Date();
      today.setHours(23, 59, 59, 999);
      if (Number.isNaN(parsed.getTime())) {
        errors.birthDate = "Format tanggal lahir tidak valid.";
      } else if (parsed > today) {
        errors.birthDate = "Tanggal lahir tidak boleh melebihi hari ini.";
      }
    }
    if (!trimmedMajor) {
      errors.major = "Silakan pilih kejuruan SMK.";
    }

    return errors;
  }

  function buildMajorOptionsHTML(selectedMajor) {
    const options = ['<option value="">Pilih jurusan SMK</option>'];
    const current = String(selectedMajor || "").trim();

    if (current && !MAJORS.includes(current)) {
      options.push(`<option value="${escapeHTML(current)}" selected>${escapeHTML(current)}</option>`);
    }

    MAJORS.forEach((major) => {
      const isSelected = major === current ? " selected" : "";
      options.push(`<option value="${escapeHTML(major)}"${isSelected}>${escapeHTML(major)}</option>`);
    });

    return options.join("");
  }

  function formatDate(value, options) {
    if (!value) return "—";
    const text = String(value).trim();
    const normalized = text.length === 10
      ? `${text}T00:00:00`
      : text.includes(" ") && !text.includes("T")
        ? text.replace(" ", "T")
        : text;
    const date = new Date(normalized);
    if (Number.isNaN(date.getTime())) return "—";
    return new Intl.DateTimeFormat("id-ID", options || { day: "2-digit", month: "short", year: "numeric" }).format(date);
  }

  function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, (character) => ({
      "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);
  }

  let toastTimer;
  function showToast(message) {
    const toast = document.querySelector("#toast");
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove("show"), 2800);
  }

  function statusClass(status) {
    return status === "Diterima" ? "accepted" : status === "Ditolak" ? "rejected" : "pending";
  }

  function mountStudentModals({ onUpdated, onDeleted } = {}) {
    if (!document.querySelector("#toast")) {
      const toastEl = document.createElement("div");
      toastEl.className = "toast";
      toastEl.id = "toast";
      toastEl.setAttribute("role", "status");
      toastEl.setAttribute("aria-live", "polite");
      document.body.appendChild(toastEl);
    }

    const oldDetail = document.querySelector("#detail-modal");
    if (oldDetail) oldDetail.remove();
    const oldDelete = document.querySelector("#delete-modal");
    if (oldDelete) oldDelete.remove();

    const wrapper = document.createElement("div");
    wrapper.innerHTML = `
      <div class="modal-backdrop hidden" id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="detail-modal">
          <div class="modal-header">
            <div>
              <p class="eyebrow">INFORMASI PENDAFTAR</p>
              <h2 id="modal-title">Edit data siswa</h2>
            </div>
            <button class="icon-button modal-close" id="modal-close" type="button" aria-label="Tutup">×</button>
          </div>
          <form id="edit-student-form" class="modal-form" novalidate>
            <div class="modal-content">
              <div class="detail-code">
                <span>KODE PENDAFTARAN</span>
                <strong id="edit-code">—</strong>
              </div>
              <div class="detail-grid">
                <div class="field-group full-width">
                  <label for="edit-name">Nama lengkap <span>*</span></label>
                  <input type="text" id="edit-name" maxlength="100" required>
                  <small class="field-error" id="edit-name-error"></small>
                </div>
                <div class="field-group full-width">
                  <label for="edit-address">Alamat lengkap <span>*</span></label>
                  <textarea id="edit-address" rows="3" maxlength="500" required></textarea>
                  <small class="field-error" id="edit-address-error"></small>
                </div>
                <div class="field-group">
                  <label for="edit-birth-date">Tanggal lahir <span>*</span></label>
                  <input type="date" id="edit-birth-date" required>
                  <small class="field-error" id="edit-birth-date-error"></small>
                </div>
                <div class="field-group">
                  <label for="edit-status">Status pendaftaran</label>
                  <div class="select-shell">
                    <select id="edit-status">
                      <option value="Menunggu">Menunggu</option>
                      <option value="Diterima">Diterima</option>
                      <option value="Ditolak">Ditolak</option>
                    </select>
                  </div>
                </div>
                <div class="field-group full-width">
                  <label for="edit-major">Kejuruan SMK <span>*</span></label>
                  <div class="select-shell">
                    <select id="edit-major" required></select>
                  </div>
                  <small class="field-error" id="edit-major-error"></small>
                </div>
              </div>
            </div>
            <div class="modal-actions">
              <button class="button button-danger-outline" id="modal-delete" type="button">Hapus data</button>
              <div class="modal-actions-right">
                <button class="button button-outline" id="modal-cancel" type="button">Batal</button>
                <button class="button button-primary" id="save-student" type="submit">Simpan perubahan</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="modal-backdrop hidden" id="delete-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="detail-modal confirm-modal">
          <div class="modal-header">
            <div>
              <p class="eyebrow">KONFIRMASI HAPUS</p>
              <h2 id="delete-modal-title">Hapus data pendaftar?</h2>
            </div>
            <button class="icon-button modal-close" id="delete-modal-close" type="button" aria-label="Tutup">×</button>
          </div>
          <div class="confirm-summary">
            <strong id="delete-student-name">—</strong>
            <small id="delete-student-code">—</small>
          </div>
          <p class="confirm-warning">Data yang dihapus akan hilang secara permanen dari database MySQL dan tidak dapat dikembalikan.</p>
          <div class="modal-actions" style="margin-top: 18px;">
            <div class="modal-actions-right">
              <button class="button button-outline" id="delete-cancel" type="button">Batal</button>
              <button class="button button-danger" id="confirm-delete" type="button">Ya, hapus data</button>
            </div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(wrapper);

    const detailModal = document.querySelector("#detail-modal");
    const deleteModal = document.querySelector("#delete-modal");
    const editForm = document.querySelector("#edit-student-form");
    const saveBtn = document.querySelector("#save-student");
    const confirmDeleteBtn = document.querySelector("#confirm-delete");
    const birthDateField = document.querySelector("#edit-birth-date");
    birthDateField.max = new Date().toISOString().slice(0, 10);

    let activeStudent = null;
    let deletingStudent = null;

    function setFieldError(id, msg) {
      const input = document.querySelector(`#${id}`);
      const err = document.querySelector(`#${id}-error`);
      if (input) input.classList.toggle("input-invalid", Boolean(msg));
      if (err) err.textContent = msg || "";
    }

    function clearEditErrors() {
      ["edit-name", "edit-address", "edit-birth-date", "edit-major"].forEach((id) => setFieldError(id, ""));
    }

    function syncBodyScroll() {
      const anyOpen = !detailModal.classList.contains("hidden") || !deleteModal.classList.contains("hidden");
      document.body.classList.toggle("modal-open", anyOpen);
    }

    function closeEdit() {
      detailModal.classList.add("hidden");
      activeStudent = null;
      syncBodyScroll();
    }

    function closeDelete() {
      deleteModal.classList.add("hidden");
      deletingStudent = null;
      syncBodyScroll();
    }

    function openEdit(student) {
      if (!student) return;
      activeStudent = student;
      clearEditErrors();
      document.querySelector("#edit-code").textContent = student.code || "—";
      document.querySelector("#edit-name").value = student.name || "";
      document.querySelector("#edit-address").value = student.address || "";
      document.querySelector("#edit-birth-date").value = student.birthDate || "";
      document.querySelector("#edit-major").innerHTML = buildMajorOptionsHTML(student.major);
      document.querySelector("#edit-status").value = student.status || "Menunggu";
      detailModal.classList.remove("hidden");
      syncBodyScroll();
      document.querySelector("#edit-name").focus();
    }

    function openDelete(student) {
      if (!student) return;
      deletingStudent = student;
      document.querySelector("#delete-student-name").textContent = student.name || "—";
      document.querySelector("#delete-student-code").textContent = `Kode: ${student.code || "—"}`;
      deleteModal.classList.remove("hidden");
      syncBodyScroll();
      document.querySelector("#delete-cancel").focus();
    }

    editForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (!activeStudent) return;

      const payload = {
        name: document.querySelector("#edit-name").value.trim(),
        address: document.querySelector("#edit-address").value.trim(),
        birthDate: document.querySelector("#edit-birth-date").value,
        major: document.querySelector("#edit-major").value,
        status: document.querySelector("#edit-status").value
      };

      const errors = validateStudentInput(payload);
      setFieldError("edit-name", errors.name || "");
      setFieldError("edit-address", errors.address || "");
      setFieldError("edit-birth-date", errors.birthDate || "");
      setFieldError("edit-major", errors.major || "");

      if (Object.keys(errors).length > 0) {
        const firstInvalid = editForm.querySelector(".input-invalid");
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      const defaultText = saveBtn.textContent;
      saveBtn.disabled = true;
      saveBtn.textContent = "Menyimpan...";

      try {
        const updated = await updateStudent(activeStudent.id, payload);
        closeEdit();
        showToast("Data pendaftar berhasil diperbarui.");
        if (typeof onUpdated === "function") await onUpdated(updated);
      } catch (error) {
        if (error.errors) {
          if (error.errors.name) setFieldError("edit-name", error.errors.name);
          if (error.errors.address) setFieldError("edit-address", error.errors.address);
          if (error.errors.birthDate) setFieldError("edit-birth-date", error.errors.birthDate);
          if (error.errors.major) setFieldError("edit-major", error.errors.major);
        }
        showToast(error.message || "Gagal memperbarui data.");
      } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = defaultText;
      }
    });

    confirmDeleteBtn.addEventListener("click", async () => {
      if (!deletingStudent) return;
      const target = deletingStudent;
      const defaultText = confirmDeleteBtn.textContent;
      confirmDeleteBtn.disabled = true;
      confirmDeleteBtn.textContent = "Menghapus...";

      try {
        await deleteStudent(target.id);
        closeDelete();
        if (activeStudent && Number(activeStudent.id) === Number(target.id)) {
          closeEdit();
        }
        showToast("Data pendaftar berhasil dihapus.");
        if (typeof onDeleted === "function") await onDeleted(target);
      } catch (error) {
        showToast(error.message || "Gagal menghapus data.");
      } finally {
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.textContent = defaultText;
      }
    });

    document.querySelector("#modal-delete").addEventListener("click", () => {
      if (activeStudent) openDelete(activeStudent);
    });
    document.querySelector("#modal-close").addEventListener("click", closeEdit);
    document.querySelector("#modal-cancel").addEventListener("click", closeEdit);
    document.querySelector("#delete-modal-close").addEventListener("click", closeDelete);
    document.querySelector("#delete-cancel").addEventListener("click", closeDelete);
    detailModal.addEventListener("click", (event) => { if (event.target === detailModal) closeEdit(); });
    deleteModal.addEventListener("click", (event) => { if (event.target === deleteModal) closeDelete(); });

    ["edit-name", "edit-address", "edit-birth-date", "edit-major"].forEach((id) => {
      const el = document.querySelector(`#${id}`);
      el.addEventListener("input", () => { if (el.classList.contains("input-invalid")) setFieldError(id, ""); });
      el.addEventListener("change", () => { if (el.classList.contains("input-invalid")) setFieldError(id, ""); });
    });

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape") return;
      if (!deleteModal.classList.contains("hidden")) closeDelete();
      else if (!detailModal.classList.contains("hidden")) closeEdit();
    });

    return { openEdit, openDelete, closeEdit, closeDelete };
  }

  window.EduSiswa = {
    MAJORS,
    fetchStudents,
    createStudent,
    updateStudent,
    deleteStudent,
    validateStudentInput,
    buildMajorOptionsHTML,
    statusClass,
    mountStudentModals,
    formatDate,
    escapeHTML,
    showToast
  };
})();
