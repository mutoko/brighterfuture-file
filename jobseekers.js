document.addEventListener("DOMContentLoaded", () => {
    let currentPage = 1;
    const applicantsPerPage = 10;
    let allApplicants = [];

    function displayApplicants(page) {
        const container = document.querySelector("#tab-1");
        container.innerHTML = ""; // Clear previous content

        if (allApplicants.error) {
            container.innerHTML = `<div class="alert alert-danger">${allApplicants.error}</div>`;
            return;
        }

        if (allApplicants.length === 0) {
            container.innerHTML = `<div class="alert alert-info">No applicants available at the moment.</div>`;
            return;
        }

        // Calculate start and end index for current page
        const startIndex = (page - 1) * applicantsPerPage;
        const endIndex = Math.min(startIndex + applicantsPerPage, allApplicants.length);
        const paginatedApplicants = allApplicants.slice(startIndex, endIndex);

        // Display applicants for current page
        paginatedApplicants.forEach(applicant => {
            // Use profile picture if available, otherwise use default user icon
            const profileImage = applicant.profilepic
                ? `<img src="${applicant.profilepic}" alt="Profile" class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">`
                : `<i class="fas fa-user text-primary" style="font-size: 2rem;"></i>`;

            const html = `
              <div class="job-item p-4 mb-4">
    <div class="row g-4">
        <!-- Left Section: Applicant Info -->
        <div class="col-sm-12 col-md-8 d-flex align-items-start flex-wrap">
            <!-- Profile Image -->
            <div class="flex-shrink-0 img-fluid border rounded bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                ${profileImage}
            </div>

            <!-- Applicant Details -->
            <div class="text-start ps-4 w-100">
                <h5 class="mb-3"><strong>Job Title:</strong> ${applicant.job_title || 'Not specified'}</h5>

                <p><strong>Motivation:</strong> </i>${applicant.motivation || 'No motivation provided'}</p>

                <p><strong>Qualifications:</strong> </i>${applicant.qualifications || 'No qualifications provided'}</p>

                <p><strong>Expected Salary:</strong></i>${applicant.salary_range || 'Salary not specified'}</p>

                <p><strong>Experience:</strong> </i>${applicant.years_experience || 'Experience not specified'}</p>
                <p><strong>Rate:</strong> </i>${applicant.rating || 'Rate not specified'}</p>
                <p>
                    <strong>Education:</strong>
                    <span>
                               ${String(applicant.primary_completed).toLowerCase() === 'yes'
                    ? '✅ Completed Primary School'
                    : '❌ Primary School Not Completed'},
                        ${String(applicant.SecondaryCompleted).toLowerCase() === 'yes'
                    ? '✅ Completed Secondary School'
                    : '❌ Secondary School Not Completed'},
                        ${applicant.college_course ? `✅ College: ${applicant.college_course}` : '❌ College Not Attended or Not Completed'}
                    </span>
                </p>

                <!-- Review Comment in a separate div -->
                <div class="mt-3">
                    <strong>Review Comment:</strong>
                    <div class="border rounded bg-light p-2 mt-1">
                        ${applicant.review_comment || 'No review comment'}
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Section: Actions -->
        <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
            <div class="d-flex mb-3">
                <a class="btn btn-primary" href="jobaposting.html">Book Now</a>
            </div>
            <small class="text-truncate">
                <i class="far fa-calendar-alt text-primary me-2"></i>
                <strong>Submitted:</strong> ${applicant.submitted_at || 'Date not available'}
            </small>
        </div>
    </div>
</div>
            `;
            container.insertAdjacentHTML("beforeend", html);
        });

        // Create pagination controls
        const totalPages = Math.ceil(allApplicants.length / applicantsPerPage);
        if (totalPages > 1) {
            const paginationHtml = `
                <div class="d-flex justify-content-center mt-4">
                    <nav aria-label="Applicant pagination">
                        <ul class="pagination">
                            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                                <button class="page-link" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>Previous</button>
                            </li>
                            
                            ${Array.from({ length: totalPages }, (_, i) => i + 1).map(pageNum => `
                                <li class="page-item ${pageNum === currentPage ? 'active' : ''}">
                                    <button class="page-link" onclick="changePage(${pageNum})">${pageNum}</button>
                                </li>
                            `).join('')}
                            
                            <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                                <button class="page-link" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>
                            </li>
                        </ul>
                    </nav>
                </div>
            `;
            container.insertAdjacentHTML("beforeend", paginationHtml);
        }

        // Add browse more button at the bottom (will also go to next page)
        const isLastPage = currentPage === Math.ceil(allApplicants.length / applicantsPerPage);
        container.insertAdjacentHTML("beforeend", `
            <div class="text-center mt-4">
                <button class="btn btn-primary py-3 px-5" 
                        onclick="changePage(${currentPage + 1})" 
                        ${isLastPage ? 'disabled' : ''}>
                    Browse More Applicants
                </button>
            </div>
        `);
    }

    // Global function to change pages
    window.changePage = (newPage) => {
        const totalPages = Math.ceil(allApplicants.length / applicantsPerPage);
        if (newPage >= 1 && newPage <= totalPages) {
            currentPage = newPage;
            displayApplicants(currentPage);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    // Fetch all applicants initially
    fetch("jobseekers.php")
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            allApplicants = data;
            displayApplicants(currentPage);
        })
        .catch(error => {
            console.error("Error fetching applicants:", error);
            const container = document.querySelector("#tab-1");
            container.innerHTML = `<div class="alert alert-danger">Error loading applicants: ${error.message}</div>`;
        });
});