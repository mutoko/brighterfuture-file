let allRecords = [];

// Function to fetch data from the backend
async function fetchData() {
    try {
        const response = await fetch('adminjobposted.php');
        const data = await response.json();
        allRecords = data;
        populateTable(allRecords);
    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

// Function to populate the table with records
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
                <td>${record.address}</td>
                <td>${record.deadline}</td>
                <td>${record.email}</td>
                <td>${record.salaryType}</td>
                <td>${record.phone}</td>
                <td>${record.status}</td>
                <td><button onclick="fetchjobposted('${record.email}', '${record.id}')" class="view-btn">VIEW PROFILE</button></td>
            `;
            tableBody.appendChild(row);
        });
    }
}

// Function to handle profile view redirection
function fetchjobposted(email, id) {
    window.location.href = `adminjobpostedprofile.html?email=${encodeURIComponent(email)}&id=${encodeURIComponent(id)}`;
}

// Function to filter the records based on the category, phone, and status
function filterRecords() {
    const selectedCategory = document.getElementById('dataType').value.toLowerCase();
    const phoneSearch = document.querySelector('.record-search').value.toLowerCase();
    const selectedStatus = document.getElementById('statusFilter').value.toLowerCase();

    const filtered = allRecords.filter(record => {
        const matchesCategory = selectedCategory ? record.jobCategory?.toLowerCase() === selectedCategory : true;
        const matchesPhone = phoneSearch ? record.phone?.toLowerCase().includes(phoneSearch) : true;
        const matchesStatus = selectedStatus ? record.status?.toLowerCase() === selectedStatus : true;
        return matchesCategory && matchesPhone && matchesStatus;
    });

    populateTable(filtered);
}

// Event listeners for changes in filters
document.getElementById('dataType').addEventListener('change', filterRecords);
document.querySelector('.record-search').addEventListener('input', filterRecords);
document.getElementById('statusFilter').addEventListener('change', filterRecords);

// Initialize the page by loading the data
window.onload = fetchData;
