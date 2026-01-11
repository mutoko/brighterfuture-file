document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const email = urlParams.get('email');

    if (!email) {
        alert('No email parameter provided');
        return;
    }

    // ✅ Store the email in localStorage
    localStorage.setItem("currentEmployeeEmail", email);

    fetch(`adminprofileemployer2.php?email=${encodeURIComponent(email)}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }

               // --- Personal Details ---
            setText("fullName", data.fullName);
            setText("idNumber", data.idNumber);
            setText("industryType", data.industryType);
            setText("Email", data.Email);
            setText("phone", data.phone);
            setText("Address", data.Address);
            setText("contactPersonName", data.contactPersonName);
            setText("contactDesignation", data.contactDesignation);
            setText("contactPhone", data.contactPhone);

            // STATUS

            setText("status", data.status);

             // --- Company Description: Hide section if null/empty ---
            if (data.companyDescp && data.companyDescp.trim() !== "") {
                setText("companyDescp", data.companyDescp);
            } else {
                const companySection = document.getElementById("companySection");
                if (companySection) {
                    companySection.style.display = "none";
                }
            }
        })
        .catch(error => {
            console.error("Error loading profile:", error);
            alert("Error loading profile data");
        });

    function setText(id, value) {
        const element = document.getElementById(id);
        if (element) element.textContent = value || "N/A";
    }
});



    document.addEventListener('DOMContentLoaded', function () {
        const editBtn = document.getElementById('editProfileBtn');

        editBtn.addEventListener('click', function (e) {
            e.preventDefault();

            // Get the text content from the company description element
            const descElement = document.getElementById('companyDescp');
            const companyDescp = descElement ? descElement.textContent.trim() : "";

            if (companyDescp === "") {
                // Redirect to individual employer form
                window.location.href = "adminregemployer_ind.html";
            } else {
                // Redirect to company employer form
                window.location.href = "adminregemployer_comp.html";
            }
        });
    });


