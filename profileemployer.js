document.addEventListener("DOMContentLoaded", function () {
    fetch("profileemployer2.php")
        .then(response => response.json())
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
        });

    // Utility function to set text content
    function setText(id, value) {
        const el = document.getElementById(id.trim());
        if (el) el.textContent = value || "";
    }
});


