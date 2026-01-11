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
    <title>U4ME | Company Profile</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="Company profile on U4ME platform">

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

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/profileemployer.CSS" rel="stylesheet">


</head>

<body>
    <div class="container-xxl bg-white p-0">

        <!-- Profile Content -->
        <div class="container py-5">
            <div class="profile-header mb-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <img src="img/favicon.png" alt="Company Logo" class="company-logo mb-3 img-fluid">
                        <p><span class="info-label">Name:</span> <span class="info-value" id="fullName"></span></p>
                        <p><span class="info-label">Verification Status:</span> <span class="info-value"
                                id="status"></span></p>
                    </div>
                    <div class="col-md-10 d-flex justify-content-end">
                        <a href="#" id="editProfileBtn" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>


            <!-- Basic Information -->
            <form>
                <!-- Basic Information -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="section-title"> Basic Information</h4>
                        <div class="card-body-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="info-label">ID/Reg Number:</span> <span class="info-value"
                                            id="idNumber"></span></p>
                                    <p><span class="info-label">Physical Address:</span> <span class="info-value"
                                            id="Address"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="info-label">Email Address:</span> <span class="info-value"
                                            id="Email"></span></p>
                                    <p><span class="info-label">Phone Number:</span> <span class="info-value"
                                            id="phone"></span></p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Company Description -->
                <div class="card mb-4" id="companySection">
                    <div class="card-body">
                        <h4 class="section-title">Company Description</h4>
                        <p><span class="info-label">Company Type:</span> <span class="info-value"
                                id="industryType"></span></p>

                        <div class="card-body-content">
                            <p class="info-value" id="companyDescp"></p>
                        </div>

                    </div>
                    <div class="card-body">
                        <h4 class="section-title"> Contact person</h4>
                        <div class="card-body-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><span class="info-label">Full Name:</span> <span class="info-value"
                                            id="contactPersonName"></span></p>
                                    <p><span class="info-label">Position:</span> <span class="info-value"
                                            id="contactDesignation"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="info-label">Phone Number:</span> <span class="info-value"
                                            id="contactPhone"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- JavaScript Libraries -->
            <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
            <script src="lib/wow/wow.min.js"></script>
            <script src="lib/easing/easing.min.js"></script>
            <script src="lib/waypoints/waypoints.min.js"></script>
            <script src="lib/owlcarousel/owl.carousel.min.js"></script>

            <!-- Template Javascript -->
            <script src="js/main.js"></script>
            <script src="adminprofileemployer.js"></script>
</body>

</html>