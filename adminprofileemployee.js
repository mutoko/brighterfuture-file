document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const email = urlParams.get('email');

    if (!email) {
        alert('No email parameter provided');
        return;
    }

    // ✅ Store the email in localStorage
    localStorage.setItem("currentEmployeeEmail", email);
    

    fetch(`adminprofileemployee2.php?email=${encodeURIComponent(email)}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }

            // --- Personal Details ---
            setText("full_name", data.full_name);
            setText("id_number", data.id_number);
            setText("dob", data.dob);
            setText("phone_numbers", data.phone_numbers);
            setText("second_phone_number", data.second_phone_number);
            setText("contact_email", data.Email);
            setText("family_number", data.family_number);
            setText("gender", data.gender);
            setText("rating", data.rating);
           
        


            // --- Place of Birth ---
            setText("birth_village", data.birth_village);
            setText("birth_sublocation", data.birth_sublocation);
            setText("birth_location", data.birth_location);
            setText("birth_division", data.birth_division);
            setText("birth_county", data.birth_county);
            setText("birth_town", data.birth_town);
            setText("chief_contact", data.chief_contact);

            // --- Growing Up ---
            setText("place_of_growing_up", data.place_of_growing_up);

            // --- Education ---
            setText("primary_school_1", data.primary_school_1);
            setText("primary_school_2", data.primary_school_2);
            setText("primary_completed", data.primary_completed);
            setText("SecondarySchool1", data.SecondarySchool1);
            setText("SecondarySchool2", data.SecondarySchool2);
            setText("SecondaryCompleted", data.SecondaryCompleted);
            setText("college_name", data.college_name);
            setText("college_course", data.college_course);
            setText("college_start_date", data.college_start_date);
            setText("college_end_date", data.college_end_date);
            setText("college_grade", data.college_grade);

            // --- Residence ---
            setText("places_resided", data.places_resided);

            // --- Father ---
            setText("father_present", data.father_present);
            setText("father_name", data.father_name);
            setText("father_phone", data.father_phone);
            setText("father_id", data.father_id);
            setText("father_residence", data.father_residence);
            setText("father_home", data.father_home);
            setText("father_name2", data.father_name2);

            // --- Mother ---
            setText("mother_present", data.mother_present);
            setText("mother_name", data.mother_name);
            setText("mother_phone", data.mother_phone);
            setText("mother_id", data.mother_id);
            setText("mother_residence", data.mother_residence);
            setText("mother_home", data.mother_home);

            // --- Siblings ---
            setText("sibling_name", data.sibling_name);
            setText("sibling_age", data.sibling_age);
            setText("sibling_id", data.sibling_id);
            setText("sibling_phone", data.sibling_phone);
            setText("sibling_name2", data.sibling_name2);
            setText("sibling_age2", data.sibling_age2);
            setText("sibling_id2", data.sibling_id2);
            setText("sibling_phone2", data.sibling_phone2);
            setText("sibling_name3", data.sibling_name3);
            setText("sibling_age3", data.sibling_age3);
            setText("sibling_id3", data.sibling_id3);
            setText("sibling_phone3", data.sibling_phone3);

            // --- Employment ---
            setText("employment_from", data.employment_from);
            setText("employment_to", data.employment_to);
            setText("employment_designation", data.employment_designation);
            setText("supervisor_name", data.supervisor_name);
            setText("company_name", data.company_name);
            setText("company_tel", data.company_tel);
            setText("company_location", data.company_location);
            setText("supervisor_tel", data.supervisor_tel);
            setText("referee_name", data.referee_name);
            setText("referee_tel", data.referee_tel);
            setText("reason_leaving", data.reason_leaving);
             setText("review_comment", data.review_comment);


            // --- Status ---
            setText("status", data.status);

            // --- Certificates ---
            renderCertificates("certificate_links", data.college_certificates);
        })
        .catch(error => {
            console.error("Error loading profile:", error);
            alert("Error loading profile data");
        });

    function setText(id, value) {
        const element = document.getElementById(id);
        if (element) element.textContent = value || "N/A";
    }

    function renderCertificates(containerId, certificates) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = "";

        if (!certificates || certificates.trim() === "") {
            container.textContent = "No certificates available.";
            return;
        }

        let certList;

        try {
            certList = JSON.parse(certificates);
            if (!Array.isArray(certList)) throw new Error();
        } catch {
            certList = certificates.split(',').map(c => c.trim());
        }

        certList.forEach((cert, index) => {
            const link = document.createElement("a");
            link.href = `${cert}`;  // Adjust as needed
            link.textContent = `Document ${index + 1}`;
            link.target = "_blank";
            link.classList.add("d-block", "text-primary", "mb-1");
            container.appendChild(link);
        });
    }
});
