document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("employerForm");
    const submitBtn = document.getElementById("submitBtn");
    const notification = document.getElementById("notification");

    if (!form || !submitBtn) {
        console.error("Form or button not found!");
        return;
    }

    // Prefill email from localStorage
    const email = localStorage.getItem("currentEmployeeEmail");
    if (email) document.getElementById("Email").value = email;

    form.addEventListener("submit", e => e.preventDefault());

    submitBtn.addEventListener("click", function (e) {
        e.preventDefault();

        if (!email) {
            showNotification("No email found in localStorage.", "error");
            return;
        }

        const formData = new FormData(form);
        formData.append("identifier", email);

        fetch("adminregemployer_comp.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.text())
            .then(text => {
                try {
                    const response = JSON.parse(text);
                    if (response.success) {
                        showNotification(response.message, "success");
                        form.reset();
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification(response.message, "error");
                    }
                } catch (err) {
                    console.error("JSON Parse Error:", err);
                    showNotification("Invalid server response.", "error");
                }
            })
            .catch(err => {
                console.error("Fetch error:", err);
                showNotification("Failed to submit form. Check server or network.", "error");
            });
    });

    function showNotification(msg, type) {
        notification.textContent = msg;
        notification.className = "";
        notification.classList.add(type === "success" ? "success" : "error");
        notification.style.display = "block";
    }

});
