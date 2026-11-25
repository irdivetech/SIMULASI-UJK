(function () {
  "use strict";

  const tableBody = document.querySelector("#student-table-body");
  const totalData = document.querySelector("#total-data");
  const studentTable = document.querySelector("#student-table");
  const emptyState = document.querySelector("#empty-state");
  const currentYear = document.querySelector("#current-year");
  let students = [];

  const modals = EduSiswa.mountStudentModals({
    onUpdated: loadAndRender,
    onDeleted: loadAndRender
  });

  function render() {
    totalData.textContent = students.length;

    if (students.length === 0) {
      studentTable.classList.add("hidden");
      emptyState.classList.remove("hidden");
      tableBody.innerHTML = "";
      return;
    }

    studentTable.classList.remove("hidden");
    emptyState.classList.add("hidden");

    tableBody.innerHTML = students.map((student, index) => `
      <tr>
        <td data-label="No.">${index + 1}</td>
        <td data-label="Nama siswa">${EduSiswa.escapeHTML(student.name || "—")}</td>
        <td data-label="Kode pendaftaran"><span class="code-text">${EduSiswa.escapeHTML(student.code || "—")}</span></td>
        <td data-label="Alamat">${EduSiswa.escapeHTML(student.address || "—")}</td>
        <td data-label="Tanggal lahir">${EduSiswa.formatDate(student.birthDate, {
          day: "2-digit",
          month: "long",
          year: "numeric"
        })}</td>
        <td data-label="Kejuruan SMK">${EduSiswa.escapeHTML(student.major || "—")}</td>
        <td data-label="Status"><span class="status-badge ${EduSiswa.statusClass(student.status)}"><span></span>${EduSiswa.escapeHTML(student.status || "Menunggu")}</span></td>
        <td data-label="Aksi">
          <div class="action-group">
            <button class="table-action" type="button" data-edit-id="${EduSiswa.escapeHTML(student.id)}">Edit</button>
            <button class="table-action danger" type="button" data-delete-id="${EduSiswa.escapeHTML(student.id)}">Hapus</button>
          </div>
        </td>
      </tr>
    `).join("");
  }

  async function loadAndRender() {
    try {
      students = await EduSiswa.fetchStudents();
      render();
    } catch (error) {
      EduSiswa.showToast(error.message || "Gagal memuat data pendaftaran.");
    }
  }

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

  currentYear.textContent = new Date().getFullYear();
  loadAndRender();
})();
