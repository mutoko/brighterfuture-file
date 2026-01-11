<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page.
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>U4ME - Employee Profile</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        .profile-header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #00B074;
        }

        .section-title {
            color: white;
            border-bottom: 2px solid white;
            padding-bottom: 5px;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .info-label {
            font-weight: bold;
            color: #495057;
        }

        .info-value {
            color: #6c757d;
        }

        .edit-btn {
            background-color: #00B074;
            color: white;
        }

        .edit-btn:hover {
            background-color: #008a5e;
            color: white;
        }

        .card-header {
            background-color: #00B074 !important;
        }

        .section-comment {
            font-style: italic;
            font-size: 0.9rem;
            color: #e0f7ea;
            margin-top: 5px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid white;
        }
    </style>
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top">
            <div class="container">
                <a href="homeemployee.php" class="navbar-brand d-flex align-items-center">
                    <h1 style="color: #009360;" class="m-0">BrighterFuture</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="homeemployee.php" class="nav-item nav-link active">Home</a>

                    </div>

                </div>
            </div>
        </nav>
        <!-- Navbar End -->

        <!-- Profile Content -->
        <div class="container py-5">
            <div class="profile-header text-center">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <img id="profileImage" src="img/favicon.png" alt="Profile Image"
                            class="profile-img mb-3">
                        <p><span class="info-label">Full Name:</span> <span class="info-value" id="full_name"></span>
                        </p>
                    </div>


                    <div class="col-md-9">
                        <div class="row">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Details Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Personal Details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><span class="info-label">ID Number:</span> <span class="info-value"
                                    id="id_number "></span></p>
                            <p><span class="info-label">Date of Birth:</span> <span class="info-value" id="dob"></span>
                            </p>
                            <div class="col-md-6">
                                <p><span class="info-label">Gender:</span> <span class="info-value" id="gender"></span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Phone Numbers:</span> <span class="info-value"
                                    id="phone_numbers"></span></p>
                            <p><span class="info-label">Email:</span> <span class="info-value"
                                    id="contact_email"></span></p>
                            <p><span class="info-label">Position in Family:</span> <span class="info-value"
                                    id="family_number"></span></p>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Birth Details Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Place of Birth Details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p><span class="info-label">Village:</span> <span class="info-value"
                                    id="birth_village"></span></p>
                            <p><span class="info-label">Sub-location:</span> <span class="info-value"
                                    id="birth_sublocation"></span></p>
                        </div>
                        <div class="col-md-4">
                            <p><span class="info-label">Location:</span> <span class="info-value"
                                    id="birth_location"></span></p>
                            <p><span class="info-label">Division:</span> <span class="info-value"
                                    id="birth_division"></span></p>
                        </div>
                        <div class="col-md-4">
                            <p><span class="info-label">County:</span> <span class="info-value"
                                    id="birth_county"></span></p>
                            <p><span class="info-label">Town:</span> <span class="info-value" id="birth_town"></span>
                            </p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p><span class="info-label">Chief/Pastor Contact:</span> <span class="info-value"
                                    id="chief_contact"></span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Growing Up Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Place of Growing Up</h3>
                </div>
                <div class="card-body">
                    <p><span class="info-label">Place:</span> <span class="info-value" id="place_of_growing_up"></span>
                    </p>
                </div>
            </div>

            <!-- Education Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Education Details</h3>
                </div>
                <div class="card-body">
                    <h5>Primary Schools</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><span class="info-label">Primary School 1:</span> <span class="info-value"
                                    id="primary_school_1"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Primary School 2:</span> <span class="info-value"
                                    id="primary_school_2"></span></p>
                        </div>
                    </div>
                    <p><span class="info-label">Primary Completed:</span> <span class="info-value"
                            id="primary_completed"></span></p>

                    <h5>Secondary Schools</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><span class="info-label">Secondary School 1:</span> <span class="info-value"
                                    id="SecondarySchool1"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Secondary School 2:</span> <span class="info-value"
                                    id="SecondarySchool2"></span></p>
                        </div>
                    </div>
                    <p><span class="info-label">Secondary Completed:</span> <span class="info-value"
                            id="SecondaryCompleted"></span></p>

                    <h5 class="mt-4">College Education</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><span class="info-label">College Name:</span> <span class="info-value"
                                    id="college_name"></span></p>
                            <p><span class="info-label">Course Taken:</span> <span class="info-value"
                                    id="college_course"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Start date:</span> <span class="info-value"
                                    id="college_start_date"></span></p>
                            <p><span class="info-label">End date:</span> <span class="info-value"
                                    id="college_end_date"></span></p>
                            <p><span class="info-label">Grade:</span> <span class="info-value"
                                    id="college_grade"></span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Residence Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Residence History</h3>
                </div>
                <div class="card-body">
                    <p><span class="info-label">Places Resided:</span></p>
                    <p class="info-value" id="places_resided"></p>
                </div>
            </div>

            <!-- Family Details Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Family Details</h3>
                </div>
                <div class="card-body">
                    <h5>Father's Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><span class="info-label">Present:</span> <span class="info-value"
                                    id="father_present"></span></p>
                            <p><span class="info-label">Name:</span> <span class="info-value" id="father_name"></span>
                            </p>
                            <p><span class="info-label">Phone:</span> <span class="info-value" id="father_phone"></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">ID Number:</span> <span class="info-value"
                                    id="father_id"></span></p>
                            <p><span class="info-label">Residence:</span> <span class="info-value"
                                    id="father_residence"></span></p>
                            <p><span class="info-label">Home Place:</span> <span class="info-value"
                                    id="father_home"></span></p>
                        </div>
                    </div>

                    <h5 class="mt-4">Mother's Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><span class="info-label">Present:</span> <span class="info-value"
                                    id="mother_present"></span></p>
                            <p><span class="info-label">Name:</span> <span class="info-value" id="mother_name"></span>
                            </p>
                            <p><span class="info-label">Phone:</span> <span class="info-value" id="mother_phone"></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">ID Number:</span> <span class="info-value"
                                    id="mother_id"></span></p>
                            <p><span class="info-label">Residence:</span> <span class="info-value"
                                    id="mother_residence"></span></p>
                            <p><span class="info-label">Home Place:</span> <span class="info-value"
                                    id="mother_home"></span></p>
                        </div>
                    </div>

                    <h5 class="mt-4">Siblings (18+ only)</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <p><span class="info-label">Name:</span> <span class="info-value" id="sibling_name"></span>
                            </p>
                            <p><span class="info-label">Age:</span> <span class="info-value" id="sibling_age"></span>
                            </p>
                            <p><span class="info-label">ID NO:</span> <span class="info-value" id="sibling_id"></span>
                            </p>
                            <p><span class="info-label">Phone:</span> <span class="info-value"
                                    id="sibling_phone"></span></p>
                        </div>
                        <div class="col-md-4">
                            <p><span class="info-label">Name:</span> <span class="info-value" id="sibling_name2"></span>
                            </p>
                            <p><span class="info-label">Age:</span> <span class="info-value" id="sibling_age2"></span>
                            </p>
                            <p><span class="info-label">ID NO:</span> <span class="info-value" id="sibling_id2"></span>
                            </p>
                            <p><span class="info-label">Phone:</span> <span class="info-value"
                                    id="sibling_phone2"></span></p>
                        </div>
                        <div class="col-md-4">
                            <p><span class="info-label">Name:</span> <span class="info-value" id="sibling_name3"></span>
                            </p>
                            <p><span class="info-label">Age:</span> <span class="info-value" id="sibling_age3"></span>
                            </p>
                            <p><span class="info-label">ID NO:</span> <span class="info-value" id="sibling_id3"></span>
                            </p>
                            <p><span class="info-label">Phone:</span> <span class="info-value"
                                    id="sibling_phone3"></span></p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Employment Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Employment Details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p><span class="info-label">From:</span> <span class="info-value"
                                    id="employment_from"></span>
                            </p>
                            <p><span class="info-label">To:</span> <span class="info-value" id="employment_to"></span>
                            </p>
                            <p><span class="info-label">Designation:</span> <span class="info-value"
                                    id="employment_designation"></span></p>
                            <p><span class="info-label">Supervisor:</span> <span class="info-value"
                                    id="supervisor_name"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Company Name:</span> <span class="info-value"
                                    id="company_name"></span></p>
                            <p><span class="info-label">Company Tel:</span> <span class="info-value"
                                    id="company_tel"></span>
                            </p>
                            <p><span class="info-label">Location:</span> <span class="info-value"
                                    id="company_location"></span></p>
                            <p><span class="info-label">Supervisor Tel No:</span> <span class="info-value"
                                    id="supervisor_tel"></span></p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p><span class="info-label">Referee Name:</span> <span class="info-value"
                                    id="referee_name"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Referee Tel No:</span> <span class="info-value"
                                    id="referee_tel"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><span class="info-label">Reason for Leaving:</span> <span class="info-value"
                                    id="reason_leaving"></span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 style="text-align: center;" class="section-title mb-0">Documents</h3>
                </div>
                <div class="card-body">
                    <div class="row">

                        <label class="form-label">Upload ID/Certificate(s)</label>
                        <input id="college_certificates" type="file" class="form-control" name="college_certificates[]"
                            multiple>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Company</h5>
                    <a class="btn btn-link text-white-50" href="">About Us</a>
                    <a class="btn btn-link text-white-50" href="">Contact Us</a>
                    <a class="btn btn-link text-white-50" href="">Our Services</a>
                    <a class="btn btn-link text-white-50" href="">Privacy Policy</a>
                    <a class="btn btn-link text-white-50" href="">Terms & Condition</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Quick Links</h5>
                    <a class="btn btn-link text-white-50" href="">About Us</a>
                    <a class="btn btn-link text-white-50" href="">Contact Us</a>
                    <a class="btn btn-link text-white-50" href="">Our Services</a>
                    <a class="btn btn-link text-white-50" href="">Privacy Policy</a>
                    <a class="btn btn-link text-white-50" href="">Terms & Condition</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Contact</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, Kasarani, Nairobi</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+254 746 784288</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Newsletter</h5>
                    <p>Get best emplyoees and employers.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text"
                            placeholder="Your email">
                        <button type="button"
                            class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">U4ME</a>, All Right Reserved.

                        Designed By <a class="border-bottom" href="">Alex Mutoko</a>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script src="./profileemployee.js"></script>
</body>

</html>