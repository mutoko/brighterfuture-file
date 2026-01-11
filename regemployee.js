// In your regemployee.js, update the requiredFields array:
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("employeeForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // Required fields - ONLY those that are visible in HTML
        const requiredFields = [
            "full_name", "phone_numbers", "dob", "gender", "profilepic"
        ];

        let isValid = true;
        requiredFields.forEach(id => {
            const field = document.getElementById(id);
            if (field) {
                field.classList.remove("is-invalid");
                if (!field.value.trim()) {
                    field.classList.add("is-invalid");
                    isValid = false;
                }

                // Special handling for file inputs
                if (field.type === 'file' && field.files.length === 0) {
                    field.classList.add("is-invalid");
                    isValid = false;
                }
            }
        });

        if (!isValid) {
            alert("Please fill in all required fields.");
            return;
        }

        // Submit via fetch
        const formData = new FormData(form);

        // Add years_experience since it's a required field in your form
        const yearsExp = document.getElementById("years_experience");
        if (yearsExp) {
            formData.append("years_experience", yearsExp.value);
        }

        fetch("regemployee.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || "Form submitted successfully!");
                    form.reset();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(err => {
                console.error("Error:", err);
                alert("Submission failed. Try again.");
            });
    });

    // Add red * to required fields
    document.querySelectorAll("form#employeeForm [required]").forEach(input => {
        const label = input.closest(".col-md-4, .col-md-6, .col-md-12, .mb-3")?.querySelector("label");
        if (label && !label.innerHTML.includes("*")) {
            label.innerHTML += ' <span style="color:red">*</span>';
        }
    });
});