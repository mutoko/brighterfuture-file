document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('employerForm');
  const submitBtn = document.getElementById('submitBtn');

  submitBtn.addEventListener('click', function (e) {
    e.preventDefault(); // Prevent default button behavior

    // Check form validity
    if (!form.checkValidity()) {
      form.classList.add('was-validated'); 
      alert("Please fill in all required fields correctly.");
      return;
    }

    // If form is valid, submit via fetch
    const formData = new FormData(form);

    fetch('regemployer_comp.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      alert(data);
      form.reset();
      form.classList.remove('was-validated'); // Reset validation state
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while submitting the form.');
    });
  });
});
