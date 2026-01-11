
let allRecords = [];
let currentPage = 1;
const recordsPerPage = 10;

// Fetch data
async function fetchData() {
    try {
        const response = await fetch('adminemployer.php');
        const data = await response.json();
        allRecords = data;
        renderTable();
        renderPagination();
    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

// Render the paginated table
function renderTable() {
    const tableBody = document.getElementById('tableBody');
    const noDataMessage = document.getElementById('noDataMessage');
    tableBody.innerHTML = '';

    const filteredRecords = filterRecords(); // Get filtered data
    const startIndex = (currentPage - 1) * recordsPerPage;
    const paginatedRecords = filteredRecords.slice(startIndex, startIndex + recordsPerPage);

    if (paginatedRecords.length === 0) {
        noDataMessage.style.display = 'block';
    } else {
        noDataMessage.style.display = 'none';
        paginatedRecords.forEach(record => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${record.id}</td>
                <td>${record.idNumber}</td>
                <td>${record.email}</td>
                <td>${record.fullName}</td>
                <td>${record.phone}</td>
                <td>${record.status}</td> 
                <td><button onclick="fetchemployee('${record.email}')" class="view-btn">VIEW PROFILE</button></td>
            `;
            tableBody.appendChild(row);
        });
    }

    renderPagination(filteredRecords.length);
}

// Filter records
function filterRecords() {
    const selectedStatus = document.getElementById('dataType').value.toLowerCase();
    const phoneSearch = document.querySelector('.record-search').value.toLowerCase();

    return allRecords.filter(record => {
        const matchesStatus = selectedStatus ? record.status.toLowerCase() === selectedStatus : true;
        const matchesPhone = phoneSearch ? record.phone.toLowerCase().includes(phoneSearch) : true;
        return matchesStatus && matchesPhone;
    });
}

// Render pagination controls
function renderPagination(totalItems) {
    const pagination = document.getElementById('pagination');
    if (!pagination) return;

    const totalPages = Math.ceil(totalItems / recordsPerPage);
    pagination.innerHTML = '';

    if (totalPages <= 1) return;

    const prevBtn = document.createElement('button');
    prevBtn.textContent = 'Previous';
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => {
        currentPage--;
        renderTable();
    };

    const nextBtn = document.createElement('button');
    nextBtn.textContent = 'Next';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.onclick = () => {
        currentPage++;
        renderTable();
    };

    const pageInfo = document.createElement('span');
    pageInfo.textContent = ` Page ${currentPage} of ${totalPages} `;

    pagination.appendChild(prevBtn);
    pagination.appendChild(pageInfo);
    pagination.appendChild(nextBtn);
}

// Profile redirection
function fetchemployee(email) {
    window.location.href = `adminprofileemployer.php?email=${email}`;
}

// Event listeners
document.getElementById('dataType').addEventListener('change', () => {
    currentPage = 1;
    renderTable();
});
document.querySelector('.record-search').addEventListener('input', () => {
    currentPage = 1;
    renderTable();
});

window.onload = fetchData;

