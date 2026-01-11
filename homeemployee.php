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
    <title>BrighterFuture - Connecting Skilled Workers with Employers</title>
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

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/homeemployee.css" rel="stylesheet">


</head>

<body>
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
                    <a href="profileemployee.php" class="nav-item nav-link">Profile</a>
                    <!-- <a href="contact.html" class="nav-item nav-link">Contact</a> -->
                    <!-- <a href="job-list.html" class="nav-item nav-link">Jobs</a> -->
                    <a href="logout.php" class="nav-item nav-link">Logout</a>
                </div>
                <a href="jobapplication.html" class="btn btn-primary ms-3 d-none d-lg-inline-block">Apply for Job <i
                        class="fa fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Dashboard Header Start -->
    <div class="container-fluid pt-5 pb-4 profile-header">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-md-2 text-center">
                    <img id="profileImage" class="rounded-circle border border-4 border-white" src="img/favicon.png"
                        alt="Profile Image" style="width: 150px; height: 150px; object-fit: cover;">

                </div>

                <div class="col-md-6">
                    <h1 class="display-6 text-white mb-3">
                        Welcome back, <span id="full_name">User</span>!
                    </h1>
                    <p class="text-white-50 mb-0">
                        Last login: <span id="last_login">Unknown</span>
                    </p>

                    <div class="d-flex flex-wrap mt-3">
                        <div class="me-4 mb-2">
                            <span class="badge bg-light text-primary p-2" id="status"></span>
                        </div>
                        <!--
                        <div class="me-4 mb-2">
                            <span class="badge bg-light text-primary p-2">Nairobi, Kenya</span>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-warning text-dark p-2">Premium Member</span>
                        </div> -->
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white rounded p-3 shadow">
                        <h5 class="text-primary mb-3">Profile Completion</h5>
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar" role="progressbar"
                                style="width: 100%; background-color: var(--primary);" aria-valuenow="100"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="mb-2">85% complete - Almost there!</p>
                        <a href="" class="btn btn-sm btn-primary">Complete Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose Us Section -->
    <div class="container-fluid section-container bg-white">
        <div class="container">
            <div class="text-center section-title">
                <h1 class="mb-3">Why BrighterFuture Works for You</h1>
                <p class="lead">We're changing how skilled workers connect with employment opportunities</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-bolt fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Quick Connections</h4>
                        <p>Get matched with employers in your area who need your specific skills. No more wasting time
                            searching - we bring opportunities to you.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-shield-alt fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Verified Employers</h4>
                        <p>We screen all employers so you only connect with legitimate job opportunities. Your safety
                            and fair treatment are our priority.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-hand-holding-usd fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Fair Payment</h4>
                        <p>Get paid what you're worth with transparent pricing. We help negotiate fair rates and ensure
                            timely payments for completed work.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-star fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Build Your Reputation</h4>
                        <p>Gain reviews and ratings that help you attract better jobs and higher pay as you establish
                            your professional reputation.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-mobile-alt fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Easy to Use</h4>
                        <p>Our simple platform works on any device. Manage your jobs, schedule, and payments all in one
                            place.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-users fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Community Support</h4>
                        <p>Join a network of skilled workers with access to training resources, job leads, and community
                            support.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- Trust Indicators Section -->
    <div class="container-fluid section-container bg-light">
        <div class="container">
            <div class="text-center section-title">
                <h1 class="mb-3">Why You Can Trust Us</h1>
                <p class="lead">We're committed to creating a fair and reliable platform for skilled workers</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="trust-badge rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-user-check fa-2x text-white"></i>
                    </div>
                    <h3 class="my-2">10,000+</h3>
                    <p>Verified Workers Connected</p>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="trust-badge rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-home fa-2x text-white"></i>
                    </div>
                    <h3 class="my-2">5,000+</h3>
                    <p>Satisfied Employers</p>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="trust-badge rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-lock fa-2x text-white"></i>
                    </div>
                    <h3 class="my-2">100%</h3>
                    <p>Payment Protection</p>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="trust-badge rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-headset fa-2x text-white"></i>
                    </div>
                    <h3 class="my-2">24/7</h3>
                    <p>Support Available</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Trust Indicators End -->

    <!-- Worker Types Section -->
    <div class="container-fluid section-container bg-white">
        <div class="container">
            <div class="text-center section-title">
                <h1 class="mb-3">We Connect All Types of Skilled Workers</h1>
                <p class="lead">Whatever your trade, we can help you find quality work opportunities</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="img/PLUMBER.jpg" class="worker-type-img" alt="Plumber">
                    <h5 class="mt-2">Plumbers</h5>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="img/ELECTRICIAN.jpg" class="worker-type-img" alt="Electrician">
                    <h5 class="mt-2">Electricians</h5>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="img/cleaners.jpg" class="worker-type-img" alt="Cleaner">
                    <h5 class="mt-2">Cleaners</h5>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="img/DJS.jpg" class="worker-type-img" alt="DJ">
                    <h5 class="mt-2">DJs</h5>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="img/DRIVERS.jpg" class="worker-type-img" alt="Driver">
                    <h5 class="mt-2">Drivers</h5>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="img/HOUSE HELP.jpg" class="worker-type-img" alt="House Help">
                    <h5 class="mt-2">House Helps</h5>
                </div>
            </div>
            <!-- <div class="text-center mt-5">
                <a href="jobs.html" class="btn btn-primary btn-lg px-4">Browse Available Jobs</a>
            </div> -->
        </div>
    </div>
    <!-- Worker Types End -->

    <!-- Testimonial Section -->
    <div class="container-fluid section-container bg-light">
        <div class="container">
            <div class="text-center section-title">
                <h1 class="mb-3">What Our Workers Say</h1>
                <p class="lead">Hear from skilled professionals who found quality work through BrighterFuture </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="testimonial-card bg-white">
                        <div class="d-flex mb-3">
                            <img src="img/MICHAEL.jpg" class="rounded-circle me-3" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-1">Michael Otieno</h5>
                                <small class="text-primary">Plumber, Nairobi</small>
                            </div>
                        </div>
                        <p>"Since joining BrighterFuture , I've doubled my income. The platform connects me directly
                            with
                            homeowners who need plumbing services. No more waiting at construction sites hoping for
                            work."</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card bg-white">
                        <div class="d-flex mb-3">
                            <img src="img/SARAH.jpg" class="rounded-circle me-3" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-1">Sarah Wanjiku</h5>
                                <small class="text-primary">House Help, Kiambu</small>
                            </div>
                        </div>
                        <p>"I found a good family to work for through BrighterFuture . The payment is fair and regular,
                            and I feel
                            respected. The platform verified my employers so I knew I could trust them."</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card bg-white">
                        <div class="d-flex mb-3">
                            <img src="img/BRIAN.jpg" class="rounded-circle me-3" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-1">DJ Brian</h5>
                                <small class="text-primary">Event DJ, Mombasa</small>
                            </div>
                        </div>
                        <p>"BrighterFuture helped me build my client base. Now I get regular bookings for weddings and
                            parties.
                            The rating system means my good work gets me more jobs."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    <div class="container-fluid bg-primary text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <h2 class="mb-2">Ready to Find Quality Work?</h2>
                    <p class="mb-0">Join thousands of skilled workers who are finding better opportunities through
                        BrighterFuture .
                        Sign up today and start connecting with employers who value your skills.</p>
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="register.html" class="btn btn-light btn-lg px-4">Get Started Now</a>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">For Job Seekers</h5>
                    <a class="btn btn-link text-white-50" href="">Browse Jobs</a>
                    <a class="btn btn-link text-white-50" href="">Job Search Tips</a>
                    <a class="btn btn-link text-white-50" href="">Career Advice</a>
                    <a class="btn btn-link text-white-50" href="">Salary Calculator</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Resources</h5>
                    <a class="btn btn-link text-white-50" href="">Help Center</a>
                    <a class="btn btn-link text-white-50" href="">Free Resume Review</a>
                    <a class="btn btn-link text-white-50" href="">Interview Prep</a>
                    <a class="btn btn-link text-white-50" href="">Online Courses</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Contact</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, Kasarani, Nairobi</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+254 746 784288</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@u4me.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Newsletter</h5>
                    <p>Get job alerts and career advice directly to your inbox.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text"
                            placeholder="Your email">
                        <button type="button"
                            class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">BrighterFuture </a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Privacy Policy</a>
                            <a href="">Terms & Conditions</a>
                            <a href="">Help</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./homeemployee.js"></script>
    <script src="./homeemployeeimg.js"></script>
</body>

</html>