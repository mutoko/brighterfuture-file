document.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search);
  const email = urlParams.get("email");
  const id = urlParams.get("id");

  if (!email || !id) {
    alert("Missing email or id parameter.");
    return;
  }

  function loadJobData() {
    fetch(`adminjobpostedprofile.php?email=${encodeURIComponent(email)}&id=${encodeURIComponent(id)}`)
      .then(response => response.json())
      .then(data => {
        if (data.error) {
          alert(data.error);
          return;
        }

        const textFields = [
          "jobTitle", "address", "jobType", "salaryType", "country",
          "jobDescription", "jobCategory", "responsibilities",
          "qualifications", "experience", "benefits",
          "Instructions", "deadline", "applicantPhone",
          "applicantMessage"
        ];

        textFields.forEach(field => {
          const el = document.getElementById(field);
          if (el) el.textContent = data[field] || "N/A";
        });

        const statusEl = document.getElementById("status");
        if (statusEl) statusEl.textContent = data.status || "N/A";

        const dropdown = document.getElementById("status_display");
        if (dropdown && data.status) dropdown.value = data.status;
      })
      .catch(error => {
        console.error("Fetch error:", error);
        alert("Error loading job data.");
      });
  }

  loadJobData();

  const form = document.getElementById("jobApplicationForm");
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const applicant_Phone = document.getElementById("applicant_Phone").value.trim();
    const applicant_Message = document.getElementById("applicant_Message").value.trim();
    const status_display = document.getElementById("status_display").value.trim();

    if (!applicant_Phone || !applicant_Message || !status_display) {
      alert("All fields are required.");
      return;
    }

    fetch(`adminjobpostedprofile.php?email=${encodeURIComponent(email)}&id=${encodeURIComponent(id)}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ applicant_Phone, applicant_Message, status_display })
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert("Application submitted successfully!");
          form.reset();
          const modal = bootstrap.Modal.getInstance(document.getElementById("applyModal"));
          if (modal) modal.hide();
          loadJobData();
        } else {
          alert("Error: " + data.message);
        }
      })
      .catch(error => {
        console.error("Submit error:", error);
        alert("Submission failed.");
      });
  });
});
