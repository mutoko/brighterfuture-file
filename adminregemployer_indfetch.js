document.addEventListener('DOMContentLoaded', function () {
    const email = localStorage.getItem("currentEmployeeEmail");

    if (!email) {
        alert('No email found in localStorage');
        return;
    }

    console.log("Email from localStorage:", email);

    fetch('adminregemployer_indfetch.php', {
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
        document.getElementById("Email").value = data.Email || '';
        document.getElementById("Address").value = data.Address || '';
        document.getElementById("phone").value = data.phone || '';
        document.getElementById("status").value = data.status || '';
    }
});

function submitFormAndRedirect(event) {
    event.preventDefault(); // Prevent default form submission
    window.location.href = 'adminregemployer_ind.html'; // Redirect to target page
}
