document.addEventListener('DOMContentLoaded', function () {
    const email = localStorage.getItem("currentEmployeeEmail");

    if (!email) {
        alert('No email found in localStorage');
        return;
    }

    console.log("Email from localStorage:", email);

    fetch('adminregemployer_compfetch.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        console.log("Received response:", data);
        if (data.success) {
            populateForm(data.data);
        } else {
            alert(data.message || 'Failed to load data');
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
    });

    function populateForm(data) {
        document.getElementById("fullName").value = data.fullName || '';
        document.getElementById("idNumber").value = data.idNumber || '';
        document.getElementById("industryType").value = data.industryType || '';
        document.getElementById("Email").value = data.Email || '';
        document.getElementById("companyPhone").value = data.phone || '';
        document.getElementById("Address").value = data.Address || '';
        document.getElementById("contactPersonName").value = data.contactPersonName || '';
        document.getElementById("contactDesignation").value = data.contactDesignation || '';
        document.getElementById("contactPhone").value = data.contactPhone || '';
        document.getElementById("companyDescription").value = data.companyDescp || '';
        document.getElementById("status").value = data.status || '';
    }
});

 function submitFormAndRedirect(event) {
    event.preventDefault(); // Stop default form submission
    window.location.href = 'adminregemployer_comp.html'; // Redirect to target page
  }