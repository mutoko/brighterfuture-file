let allRecords = [];

async function fetchData() {
    try {
        const response = await fetch('adminjobapplied.php');
        const data = await response.json();
        allRecords = data;
        populateTable(allRecords);
    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

function populateTable(records) {
    const tableBody = document.getElementById('tableBody');
    const noDataMessage = document.getElementById('noDataMessage');
    tableBody.innerHTML = '';

    if (records.length === 0) {
        noDataMessage.style.display = 'block';
    } else {
        noDataMessage.style.display = 'none';

        records.forEach(record => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${record.id}</td>
                <td>${record.jobCategory}</td>
                <td>${record.jobType}</td>
                <td>${record.email}</td>
                <td>${record.jobTitle}</td>
                <td>${record.phone_numbers}</td>
                <td>
                    <button onclick="fetchjobposted('${record.email}', '${record.id}')" class="view-btn">VIEW PROFILE</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }
}

// Filter by category dropdown
document.getElementById('dataType').addEventListener('change', filterRecords);
document.querySelector('.record-search').addEventListener('input', filterRecords);
document.getElementById('jobTitleSearch').addEventListener('input', filterRecords);

// Redirect with email and id
function fetchjobposted(email, id) {
    window.location.href = `adminjobappliedprofile.html?email=${encodeURIComponent(email)}&id=${encodeURIComponent(id)}`;
}

// Filter records based on selected filters
function filterRecords() {
    const selectedCategory = document.getElementById('dataType').value;
    const phoneSearch = document.querySelector('.record-search').value.toLowerCase();
    const jobTitleSearch = document.getElementById('jobTitleSearch').value.toLowerCase();

    const filtered = allRecords.filter(record => {
        const matchesCategory = selectedCategory ? record.jobCategory === selectedCategory : true;
        const matchesPhone = phoneSearch ? record.phone_numbers.toLowerCase().includes(phoneSearch) : true;
        const matchesJobTitle = jobTitleSearch ? record.jobTitle.toLowerCase().includes(jobTitleSearch) : true;
        return matchesCategory && matchesPhone && matchesJobTitle;
    });

    populateTable(filtered);
}

// Load data on page load
window.onload = fetchData;
