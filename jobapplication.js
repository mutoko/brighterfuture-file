
document.getElementById('jobApplicationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;

    // Manual validation for required fields (excluding file upload)
    const requiredFields = [
        'jobCategory',
        'jobTitle',
        'salaryRange',
        'salaryRange1',
        'salaryRange2',
        'salaryRange3',
        'availability',
        'jobType',
        'qualifications',
        'bestChoice',
        'termsAgreement',
        'privacyAgreement'
    ];

    let formIsValid = true;
    let firstInvalidField = null;

    requiredFields.forEach(function(id) {
        const field = document.getElementById(id);

        if (field) {
            const isEmpty = 
                (field.type === 'checkbox' && !field.checked) ||
                (field.tagName === 'SELECT' && field.value === '') ||
                (field.tagName === 'TEXTAREA' && field.value.trim() === '') ||
                (field.tagName === 'INPUT' && field.type === 'text' && field.value.trim() === '');

            if (isEmpty) {
                formIsValid = false;
                field.classList.add('is-invalid');
                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            } else {
                field.classList.remove('is-invalid');
            }
        }
    });

    if (!formIsValid) {
        alert("Please fill all required fields before submitting.");
        if (firstInvalidField) {
            firstInvalidField.focus();
        }
        return;
    }

    // Proceed with form submission using fetch
    const formData = new FormData(form);

    fetch('jobapplication.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        form.reset();

        // Remove validation styles after reset
        requiredFields.forEach(id => {
            const field = document.getElementById(id);
            if (field) field.classList.remove('is-invalid');
        });
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while submitting the form.');
    });
});



// more jobs to be selected const jobOptions = 
  [
        "Social Media Coordinator", "Fitness Trainer", "Accountant", "DJ", "MC", "Supervisor", "IT Support",
        "Chef", "Cook", "Waiter/Service", "House Keeper and Laundry", "Car Washer", "Security", "Counter man/lady",
        "Gardener", "Cleaner", "Receptionist", "Bouncer", "Hairdresser", "Barber"
    ];

    function showJobSelection() {
        const modal = document.getElementById('jobModal');
        const container = document.getElementById('jobCheckboxList');
        container.innerHTML = '';

        jobOptions.forEach(job => {
            const id = 'job_' + job.replace(/\s+/g, '_');
            container.innerHTML += `
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="${job}" id="${id}">
                    <label class="form-check-label" for="${id}">${job}</label>
                </div>
            `;
        });

        modal.style.display = 'block';
    }

    function closeJobModal() {
        document.getElementById('jobModal').style.display = 'none';
    }

    function applySelectedJobs() {
        const checkboxes = document.querySelectorAll('#jobCheckboxList input[type="checkbox"]:checked');
        const selectedJobs = Array.from(checkboxes).map(cb => cb.value);
        document.getElementById('jobTitle').value = selectedJobs.join(', ');
        closeJobModal();
    }

    // Optional: Close modal when clicking outside (lightweight version)
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('jobModal');
        if (e.target === modal) {
            closeJobModal();
        }
    });