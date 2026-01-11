document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById("individualForm");
  const submitBtn = document.getElementById("submitBtn");

  submitBtn.addEventListener("click", function (e) {
    e.preventDefault(); // Prevent default button action

    // Check if the form is valid
    if (!form.checkValidity()) {
      form.classList.add("was-validated"); // Optional: Bootstrap styling
      alert("Please fill in all required fields correctly.");
      return;
    }

    // Proceed with submission if valid
    const formData = new FormData(form);

    fetch("regemployer_ind.php", {
      method: "POST",
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      alert(data);
      form.reset();
      form.classList.remove("was-validated"); // Reset validation feedback
    })
    .catch(error => {
      alert("An error occurred.");
      console.error("Error:", error);
    });
  });
});
