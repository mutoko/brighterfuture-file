
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("jobPostingForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // Sync contenteditable data to hidden inputs
        document.getElementById("jobDescription").value = document.getElementById("jobDescriptionEditor").innerHTML.trim();
        document.getElementById("responsibilities").value = document.getElementById("responsibilitiesEditor").innerHTML.trim();
        document.getElementById("qualifications").value = document.getElementById("qualificationsEditor").innerHTML.trim();

        // Required field IDs
        const requiredFieldIds = [
            "jobTitle", "jobCategory", "jobType", "vacancies",
            "country", "city", "salaryType", "deadline",
            "jobDescription", "responsibilities", "qualifications",
            "termsAgreement"
        ];

        for (let id of requiredFieldIds) {
            const field = document.getElementById(id);
            if (field.type === "checkbox") {
                if (!field.checked) {
                    alert("Please agree to the terms before submitting.");
                    return;
                }
            } else if (!field.value.trim()) {
                alert(`Please fill the required field: ${id}`);
                field.focus();
                return;
            }
        }

        // Submit via fetch
        const formData = new FormData(form);

        fetch("jobaposting.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(response => {
            alert(response);
            form.reset();
            // Clear rich text editors too
            document.getElementById("jobDescriptionEditor").innerHTML = '';
            document.getElementById("responsibilitiesEditor").innerHTML = '';
            document.getElementById("qualificationsEditor").innerHTML = '';
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred while submitting the form.");
        });
    });
});

