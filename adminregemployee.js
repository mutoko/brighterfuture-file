document.addEventListener("DOMContentLoaded", function () {
    // Prevent default form submit behavior
    document.getElementById("employeeForm").addEventListener("submit", function (e) {
        e.preventDefault();
    });

    // Submit only on submit button click
    document.getElementById("submitBtn").addEventListener("click", function (e) {
        e.preventDefault();

        const identifier = localStorage.getItem("currentEmployeeEmail");
        if (!identifier) {
            console.error("❌ Identifier missing from localStorage");
            alert("No email or phone number found in localStorage");
            return;
        }

        const form = document.getElementById("employeeForm");
        const formData = new FormData(form);
        formData.append("identifier", identifier);

        fetch("adminregemployee.php", {
            method: "POST",
            body: formData
        })
            .then(res => {
                console.log("📡 Raw response:", res);

                if (!res.ok) {
                    throw new Error(`HTTP error! Status: ${res.status}`);
                }

                return res.text(); // read raw text first
            })
            .then(text => {
                console.log("📨 Response text:", text);

                try {
                    const response = JSON.parse(text);
                    alert(response.message);

                    if (response.success) {
                        form.reset();
                        setTimeout(() => location.reload(), 1);
                    }
                } catch (err) {
                    console.error("❌ JSON Parse Error:", err);
                    alert("Invalid JSON response. Check console.");
                }
            })
            .catch(error => {
                console.error("❌ Fetch/Error details:", error);
                alert(error.message); // show exact error
            });
    });
});
