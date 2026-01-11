
document.getElementById("submitBtn").addEventListener("click", function (e) {
  e.preventDefault();
  const form = document.getElementById("registrationForm");
  const formData = new FormData(form);

  fetch("register.php", {
    method: "POST",
    body: formData
  })
    .then(response => response.text())
    .then(data => {
      alert(data);
      form.reset();
    })
    .catch(error => {
      alert("An error occurred.");
      console.error("Error:", error);
    });
});
