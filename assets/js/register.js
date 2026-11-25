(function () {
  "use strict";

  const $ = (selector) => document.querySelector(selector);
  const form = $("#registration-form");
  const successPanel = $("#success-panel");
  const birthDateInput = $("#birth-date");
  const submitButton = $("#submit-button");
  let latestCode = "";

  function setError(fieldId, message) {
    const field = $("#" + fieldId);
    const error = $("#" + fieldId + "-error");
    field.classList.toggle("input-invalid", Boolean(message));
    error.textContent = message || "";
  }

  function validateForm() {
    const errors = EduSiswa.validateStudentInput({
      name: $("#full-name").value,
      address: $("#address").value,
      birthDate: birthDateInput.value,
      major: $("#major").value
    });

    setError("full-name", errors.name || "");
    setError("address", errors.address || "");
    setError("birth-date", errors.birthDate || "");
    setError("major", errors.major || "");

    return Object.keys(errors).length === 0;
  }

  function clearErrors() {
    ["full-name", "address", "birth-date", "major"].forEach((id) => setError(id, ""));
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!validateForm()) {
      const firstInvalid = form.querySelector(".input-invalid");
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    const defaultLabel = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.innerHTML = "<span>Menyimpan pendaftaran...</span><span>⏳</span>";

    try {
      const created = await EduSiswa.createStudent({
        name: $("#full-name").value.trim(),
        address: $("#address").value.trim(),
        birthDate: birthDateInput.value,
        major: $("#major").value
      });

      latestCode = created.code;
      $("#generated-code").textContent = created.code;
      form.classList.add("hidden");
      $(".form-heading").classList.add("hidden");
      successPanel.classList.remove("hidden");
      EduSiswa.showToast("Pendaftaran berhasil disimpan ke database.");
      window.scrollTo({ top: 0, behavior: "smooth" });
    } catch (error) {
      if (error.errors) {
        if (error.errors.name) setError("full-name", error.errors.name);
        if (error.errors.address) setError("address", error.errors.address);
        if (error.errors.birthDate) setError("birth-date", error.errors.birthDate);
        if (error.errors.major) setError("major", error.errors.major);
      }
      EduSiswa.showToast(error.message || "Gagal menyimpan pendaftaran ke database.");
    } finally {
      submitButton.disabled = false;
      submitButton.innerHTML = defaultLabel;
    }
  });

  $("#copy-code").addEventListener("click", async () => {
    try {
      await navigator.clipboard.writeText(latestCode);
      EduSiswa.showToast("Kode pendaftaran berhasil disalin.");
    } catch (error) {
      EduSiswa.showToast(`Kode pendaftaran: ${latestCode}`);
    }
  });

  $("#register-again").addEventListener("click", () => {
    form.reset();
    clearErrors();
    form.classList.remove("hidden");
    $(".form-heading").classList.remove("hidden");
    successPanel.classList.add("hidden");
    latestCode = "";
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  ["full-name", "address", "birth-date", "major"].forEach((id) => {
    const field = $("#" + id);
    field.addEventListener("input", () => { if (field.classList.contains("input-invalid")) setError(id, ""); });
    field.addEventListener("change", () => { if (field.classList.contains("input-invalid")) setError(id, ""); });
  });

  birthDateInput.max = new Date().toISOString().slice(0, 10);
  $("#register-year").textContent = new Date().getFullYear();
})();
