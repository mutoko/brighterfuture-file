document.addEventListener("DOMContentLoaded", () => {
    fetch('dashboard.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById('jobPosted').textContent = data.job_posted;
            document.getElementById('jobApplications').textContent = data.job_applications;
            document.getElementById('employers').textContent = data.employers;
            document.getElementById('employees').textContent = data.employees;
        })
        .catch(error => {
            console.error("Error loading dashboard stats:", error);
        });
});