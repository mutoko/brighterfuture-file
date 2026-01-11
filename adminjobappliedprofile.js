document.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search);
  const email = urlParams.get("email");
  const id = urlParams.get("id");

  if (!email || !id) {
    alert("Missing email or id parameter.");
    return;
  }

  // Optional: store in localStorage
  localStorage.setItem("currentEmployeeEmail", email);
  localStorage.setItem("currentEmployeeId", id);

  // Fetch profile data using both email and id
  fetch(`adminjobappliedprofile.php?email=${encodeURIComponent(email)}&id=${encodeURIComponent(id)}`)
    .then((response) => {
      if (!response.ok) throw new Error("Network response was not ok");
      return response.json();
    })
    .then((data) => {
      if (data.error) {
        alert(data.error);
        return;
      }

      const salaryFields = ["salary_range", "salary_range1", "salary_range2", "salary_range3"];
      const fields = [
        "jobCategory",
        "jobTitle",
        ...salaryFields,
        "availability",
        "best_choice",
        "qualifications",
        "motivation",
        "phone_number",
        "second_phone_number"
      ];

      fields.forEach((field) => {
        const el = document.getElementById(field);
        if (!el) return;

        let value = data[field] || "N/A";

        // Format salary fields: add Ksh + thousand separators
        if (salaryFields.includes(field) && value !== "N/A") {
          const number = parseFloat(value.toString().replace(/[^0-9.]/g, ""));
          if (!isNaN(number)) {
            value = "Ksh " + new Intl.NumberFormat("en-KE").format(number);
          }
        }

        el.textContent = value;
      });
    })
    .catch((error) => {
      console.error("Error loading profile:", error);
      alert("Error loading profile data");
    });
});
