(function () {
  "use strict";

  const $ = (selector) => document.querySelector(selector);
  const tableBody = $("#student-table-body");
  const searchInput = $("#search-input");
  const statusFilter = $("#status-filter");
  const majorFilter = $("#major-filter");
  let students = [];

  const modals = EduSiswa.mountStudentModals({
    onUpdated: refresh,
    onDeleted: refresh
  });

  function updateStats() {
    $("#stat-total").textContent = students.length;
    $("#stat-pending").textContent = students.filter((student) => student.status === "Menunggu").length;
    $("#stat-accepted").textContent = students.filter((student) => student.status === "Diterima").length;
    $("#stat-rejected").textContent = students.filter((student) => student.status === "Ditolak").length;
    $("#nav-total").textContent = students.length;
  }

  function updateMajorFilter() {
    const currentValue = majorFilter.value;
    const majors = [...new Set([...(EduSiswa.MAJORS || []), ...students.map((student) => student.major).filter(Boolean)])]
      .sort((a, b) => a.localeCompare(b, "id"));
    majorFilter.innerHTML = '<option value="all">Semua kejuruan</option>' +
      majors.map((major) => `<option value="${EduSiswa.escapeHTML(major)}">${EduSiswa.escapeHTML(major)}</option>`).join("");
    majorFilter.value = majors.includes(currentValue) ? currentValue : "all";
  }

  function getFilteredStudents() {
    const keyword = searchInput.value.trim().toLocaleLowerCase("id");
    const status = statusFilter.value;
    const major = majorFilter.value;
    return students.filter((student) => {
      const matchesKeyword = !keyword ||
        student.name.toLocaleLowerCase("id").includes(keyword) ||
        student.code.toLocaleLowerCase("id").includes(keyword);
      const matchesStatus = status === "all" || student.status === status;
      const matchesMajor = major === "all" || student.major === major;
      return matchesKeyword && matchesStatus && matchesMajor;
    });
  }

  function renderTable() {
    const filtered = getFilteredStudents();
    tableBody.innerHTML = filtered.map((student) => `
      <tr>
        <td data-label="Siswa"><div class="student-cell"><div class="avatar student-avatar">${EduSiswa.escapeHTML(student.name.trim().split(/\s+/).slice(0, 2).map((part) => part[0]).join("").toUpperCase())}</div><div class="student-name"><strong>${EduSiswa.escapeHTML(student.name)}</strong><small>${EduSiswa.escapeHTML(student.address || "Alamat belum diisi")}</small></div></div></td>
        <td data-label="Kode pendaftaran"><span class="code-text">${EduSiswa.escapeHTML(student.code)}</span></td>
        <td data-label="Tanggal daftar">${EduSiswa.formatDate(student.createdAt)}</td>
        <td data-label="Kejuruan SMK"><span class="major-text" title="${EduSiswa.escapeHTML(student.major)}">${EduSiswa.escapeHTML(student.major)}</span></td>
        <td data-label="Status"><span class="status-badge ${EduSiswa.statusClass(student.status)}"><span></span>${EduSiswa.escapeHTML(student.status)}</span></td>
        <td data-label="Aksi">
          <div class="action-group">
            <button class="table-action" type="button" data-edit-id="${EduSiswa.escapeHTML(student.id)}">Edit</button>
            <button class="table-action danger" type="button" data-delete-id="${EduSiswa.escapeHTML(student.id)}">Hapus</button>
          </div>
        </td>
      </tr>
    `).join("");

    $("#empty-state").classList.toggle("hidden", filtered.length !== 0);
    $(".table-scroll").classList.toggle("has-empty", filtered.length === 0);
    $("#table-summary").textContent = `Menampilkan ${filtered.length} dari ${students.length} data`;
    updateStats();
  }

  async function refresh() {
    try {
      students = await EduSiswa.fetchStudents();
      updateMajorFilter();
      renderTable();
    } catch (error) {
      EduSiswa.showToast(error.message || "Gagal memuat data dari database.");
    }
  }

  function exportCSV() {
    if (!students.length) {
      EduSiswa.showToast("Belum ada data untuk diekspor.");
      return;
    }
    const headers = ["Kode Pendaftaran", "Nama", "Alamat", "Tanggal Lahir", "Kejuruan SMK", "Status", "Tanggal Daftar"];
    const rows = students.map((student) => [
      student.code,
      student.name,
      student.address,
      student.birthDate,
      student.major,
      student.status,
      EduSiswa.formatDate(student.createdAt)
    ]);
    const csv = [headers, ...rows]
      .map((row) => row.map((value) => `"${String(value ?? "").replace(/"/g, '""')}"`).join(","))
      .join("\r\n");
    const blob = new Blob(["\uFEFF" + csv], { type: "text/csv;charset=utf-8;" });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = `data-pendaftar-${new Date().toISOString().slice(0, 10)}.csv`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
    EduSiswa.showToast("File CSV berhasil disiapkan.");
  }

  searchInput.addEventListener("input", renderTable);
  statusFilter.addEventListener("change", renderTable);
  majorFilter.addEventListener("change", renderTable);
  tableBody.addEventListener("click", (event) => {
    const editBtn = event.target.closest("[data-edit-id]");
    if (editBtn) {
      const student = students.find((item) => Number(item.id) === Number(editBtn.dataset.editId));
      modals.openEdit(student);
      return;
    }

    const deleteBtn = event.target.closest("[data-delete-id]");
    if (deleteBtn) {
      const student = students.find((item) => Number(item.id) === Number(deleteBtn.dataset.deleteId));
      modals.openDelete(student);
    }
  });
  $("#export-csv").addEventListener("click", exportCSV);

  const sidebar = $("#sidebar");
  $("#menu-toggle").addEventListener("click", () => {
    const isOpen = sidebar.classList.toggle("sidebar-open");
    $("#menu-toggle").setAttribute("aria-expanded", String(isOpen));
  });
  document.addEventListener("click", (event) => {
    if (window.innerWidth <= 800 && sidebar.classList.contains("sidebar-open") && !sidebar.contains(event.target) && !$("#menu-toggle").contains(event.target)) {
      sidebar.classList.remove("sidebar-open");
      $("#menu-toggle").setAttribute("aria-expanded", "false");
    }
  });

  $("#today-label").textContent = new Intl.DateTimeFormat("id-ID", { weekday: "long", day: "numeric", month: "long", year: "numeric" }).format(new Date());
  $("#footer-year").textContent = new Date().getFullYear();
  refresh();
})();
