<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to login page
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>U4ME | Hire Trusted Skilled Professionals | Verified Workers</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords"
        content="hire skilled workers, find plumbers, electricians near me, home services, reliable cleaners, verified professionals">
    <meta name="description"
        content="U4ME connects you with pre-vetted skilled professionals for all your home and business needs. Enjoy guaranteed quality, transparent pricing, and 24/7 support.">

    <!-- Favicon -->
    <link href="img/favicon.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/homeemployer.css" rel="stylesheet">


</head>

<body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a href="homeemployer.php" class="navbar-brand d-flex align-items-center">
                <h1 style="color: #009360;" class="m-0">BrighterFuture</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto">
                    <a href="homeemployer.php" class="nav-item nav-link active">Home</a>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                    <a href="profileemployer.php" class="nav-item nav-link">Profile</a>
                    <a href="job seekers.html" class="nav-item nav-link">Job seekers</a>
                    <a href="logout.php" class="nav-item nav-link active">Logout</a>
                </div>
                <div class="ms-lg-3 d-flex align-items-center">
                    <a href="jobaposting.html" class="btn btn-primary">Post a Job <i
                            class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Hero Sections -->
    <div class="container-fluid hero-section">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-white mb-4">Find Trusted Skilled Professionals in Minutes</h1>
                    <p class="lead text-white mb-4">U4ME connects you with pre-vetted, background-checked professionals
                        for all your home service and business needs. Quality guaranteed.</p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill"><i
                                class="fas fa-check-circle me-1"></i> Verified Workers</span>
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill"><i
                                class="fas fa-check-circle me-1"></i> Satisfaction Guarantee</span>
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill"><i
                                class="fas fa-check-circle me-1"></i> Transparent Pricing</span>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="jobaposting.html" class="btn btn-light btn-lg px-4">Post a Job - It's Free</a>
                        <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4">How It Works</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-white rounded-3 p-4 shadow-lg">
                        <h4 class="text-primary mb-3">Find Help Today</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">What service do you need?</label>
                                <select class="form-select form-select-lg">
                                    <option selected>Select service...</option>
                                    <option value="" selected disabled>Select a position</option>
                                    <option value="Social Media Coordinator">Social Media Coordinator</option>
                                    <option value="Fitness Trainer">Fitness Trainer</option>
                                    <option value="Accountant">Accountant</option>
                                    <option value="DJ">DJ</option>
                                    <option value="MC">MC</option>
                                    <option value="supervisor">supervisor</option>
                                    <option value="IT support">IT support</option>
                                    <option value="Chef">Chef</option>
                                    <option value="Cook">Cook</option>
                                    <option value="Waiter/Service">Waiter/Service </option>
                                    <option value="House Keeper and laundry">House Keeper and laundry </option>
                                    <option value="Car washer">Car washer </option>
                                    <option value="Security">Security </option>
                                    <option value="Counter man/lady">Counter man/lady</option>
                                    <option value="Other">Other (Specify below)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Where do you need service?</label>
                                <input type="text" class="form-control form-control-lg"
                                    placeholder="Enter your location">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">When do you need service?</label>
                                <select class="form-select form-select-lg">
                                    <option selected>As soon as possible</option>
                                    <option>Today</option>
                                    <option>Tomorrow</option>
                                    <option>This week</option>
                                    <option>Next week</option>
                                    <option>Flexible date</option>
                                </select>
                            </div>
                            <button type="button" class="btn btn-primary btn-lg w-100 py-3" id="findWorkersBtn">
                                Find Available Workers
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Why Choose Us Section -->
    <div class="container-fluid section-container bg-white">
        <div class="container">
            <div class="text-center section-title">
                <span class="text-primary fw-bold">WHY CHOOSE U4ME</span>
                <h2 class="mb-3">The Better Way to Hire Skilled Professionals</h2>
                <p class="lead mx-auto" style="max-width: 700px;">We've reinvented the hiring process to save you time,
                    money, and hassle while ensuring quality results.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-user-shield fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Rigorous Vetting</h4>
                        <p class="mb-0">Every professional undergoes identity verification, skill assessment, background
                            checks, and license validation. We verify so you don't have to.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-bolt fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Fast Matching</h4>
                        <p class="mb-0">Get multiple qualified candidates within hours, not days. Our smart matching
                            system connects you with workers who meet your exact requirements.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-hand-holding-usd fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Transparent Pricing</h4>
                        <p class="mb-0">See upfront rates based on market standards. No hidden fees or surprise charges.
                            Pay only when the work is completed to your satisfaction.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-star fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Performance Ratings</h4>
                        <p class="mb-0">Detailed worker profiles show ratings, reviews, completed jobs, and response
                            rates from previous employers to help you make informed decisions.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-calendar-check fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Easy Scheduling</h4>
                        <p class="mb-0">Coordinate directly with workers through our messaging system. View real-time
                            availability and book appointments that fit your schedule.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card bg-light text-center h-100">
                        <div
                            class="icon-circle bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto">
                            <i class="fas fa-umbrella fa-2x text-white"></i>
                        </div>
                        <h4 class="mb-3">Happiness Guarantee</h4>
                        <p class="mb-0">We stand behind every job. If you're not completely satisfied, we'll work to
                            make it right or provide a full refund. Your peace of mind is guaranteed.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->

    <!-- How It Works Section -->
    <div class="container-fluid section-container bg-light" id="how-it-works">
        <div class="container">
            <div class="text-center section-title">
                <span class="text-primary fw-bold">OUR PROCESS</span>
                <h2 class="mb-3">How U4ME Works</h2>
                <p class="lead mx-auto" style="max-width: 700px;">Simple steps to find the perfect professional for your
                    needs</p>
            </div>
            <div class="row g-5 position-relative">
                <div class="process-connector d-none d-md-block"></div>

                <div class="col-md-6 col-lg-3 text-center process-step">
                    <div class="bg-white rounded-3 p-4 h-100">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-edit fa-2x"></i>
                        </div>
                        <h4>1. Post Your Job</h4>
                        <p>Describe the work you need done - it's free to post and takes just 2 minutes.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 text-center process-step">
                    <div class="bg-white rounded-3 p-4 h-100">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h4>2. Receive Bids</h4>
                        <p>Qualified professionals will contact you with quotes, availability, and questions.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 text-center process-step">
                    <div class="bg-white rounded-3 p-4 h-100">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                        <h4>3. Compare & Choose</h4>
                        <p>Review profiles, ratings, and prices to select the best professional for your job.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 text-center process-step">
                    <div class="bg-white rounded-3 p-4 h-100">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <h4>4. Get It Done</h4>
                        <p>The professional completes the job to your satisfaction. Pay securely through the platform.
                        </p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="regemployer.php" class="btn btn-primary btn-lg px-5">Get Started Now</a>
            </div>
        </div>
    </div>
    <!-- How It Works End -->

    <!-- Worker Types Section -->
    <div class="container-fluid section-container bg-white">
        <div class="container">
            <div class="text-center section-title">
                <span class="text-primary fw-bold">OUR SERVICES</span>
                <h2 class="mb-3">Find Professionals for Any Task</h2>
                <p class="lead mx-auto" style="max-width: 700px;">We connect you with skilled professionals across all
                    trades and services</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=plumbing" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/PLUMBER.jpg" class="worker-type-img" alt="Plumber">
                            <h5 class="mb-2">Plumbers</h5>
                            <p class="small text-muted mb-2">Leak repairs, installations, maintenance</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=electrical" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/ELECTRICIAN.jpg" class="worker-type-img" alt="Electrician">
                            <h5 class="mb-2">Electricians</h5>
                            <p class="small text-muted mb-2">Wiring, repairs, installations</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=cleaning" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/cleaners.jpg" class="worker-type-img" alt="Cleaner">
                            <h5 class="mb-2">Cleaners</h5>
                            <p class="small text-muted mb-2">Home, office, deep cleaning</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=driving" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/DRIVERS.jpg" class="worker-type-img" alt="Driver">
                            <h5 class="mb-2">Drivers</h5>
                            <p class="small text-muted mb-2">Personal, delivery, logistics</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=carpentry" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/carpenter.jpg" class="worker-type-img" alt="Carpenter">
                            <h5 class="mb-2">Carpenters</h5>
                            <p class="small text-muted mb-2">Furniture, repairs, installations</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=gardening" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/gardener.jpg" class="worker-type-img" alt="Gardener">
                            <h5 class="mb-2">Gardeners</h5>
                            <p class="small text-muted mb-2">Landscaping, maintenance</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=house-help" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/HOUSE HELP.jpg" class="worker-type-img" alt="House Help">
                            <h5 class="mb-2">House Helps</h5>
                            <p class="small text-muted mb-2">Cooking, cleaning, childcare</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="workers.html?category=technicians" class="text-decoration-none">
                        <div class="worker-type-card text-center">
                            <img src="img/electrician.jpg" class="worker-type-img" alt="Technician">
                            <h5 class="mb-2">Technicians</h5>
                            <p class="small text-muted mb-2">Appliance, AC, electronics repair</p>
                        </div>
                    </a>
                </div>
            </div>
            <div class="text-center mt-5">

            </div>
        </div>
    </div>
    <!-- Worker Types End -->

    <!-- Stats Section -->
    <div class="container-fluid py-5 bg-primary text-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 text-center">
                    <div
                        class="trust-badge bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <h2 class="my-2 fw-bold">10,000+</h2>
                    <p class="mb-0">Verified Professionals</p>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div
                        class="trust-badge bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-smile fa-2x"></i>
                    </div>
                    <h2 class="my-2 fw-bold">4.8/5</h2>
                    <p class="mb-0">Average Rating</p>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div
                        class="trust-badge bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-home fa-2x"></i>
                    </div>
                    <h2 class="my-2 fw-bold">15,000+</h2>
                    <p class="mb-0">Jobs Completed</p>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div
                        class="trust-badge bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h2 class="my-2 fw-bold">2 Hours</h2>
                    <p class="mb-0">Average Response Time</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Stats End -->

    <!-- Testimonial Section -->
    <div class="container-fluid section-container bg-light">
        <div class="container">
            <div class="text-center section-title">
                <span class="text-primary fw-bold">TESTIMONIALS</span>
                <h2 class="mb-3">Trusted by Thousands of Employers</h2>
                <p class="lead mx-auto" style="max-width: 700px;">Hear from homeowners and businesses who found reliable
                    help through U4ME</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="testimonial-card bg-white">
                        <div class="d-flex mb-3">
                            <img src="img/michael.jpg" class="rounded-circle me-3" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-1">James Mwangi</h5>
                                <small class="text-primary">Homeowner, Nairobi</small>
                            </div>
                        </div>
                        <p class="mb-3">"I needed a plumber urgently when my pipe burst. U4ME connected me with a
                            professional who arrived within 2 hours and fixed the issue at a fair price. The platform
                            saved me from what could have been a disaster."</p>
                        <div class="text-warning mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small class="text-muted">Verified review - Plumbing job completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card bg-white">
                        <div class="d-flex mb-3">
                            <img src="img/sarah.jpg" class="rounded-circle me-3" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-1">Sarah Kamau</h5>
                                <small class="text-primary">Restaurant Owner</small>
                            </div>
                        </div>
                        <p class="mb-3">"Finding reliable cleaners for my restaurant was always a challenge. Through
                            U4ME, I found a team that shows up on time and does excellent work. I've been using the same
                            team weekly for 8 months now."</p>
                        <div class="text-warning mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small class="text-muted">Verified review - Cleaning service</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card bg-white">
                        <div class="d-flex mb-3">
                            <img src="img/brian.jpg" class="rounded-circle me-3" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-1">David Ochieng</h5>
                                <small class="text-primary">Property Manager</small>
                            </div>
                        </div>
                        <p class="mb-3">"U4ME has become our go-to for maintenance staff across our apartment buildings.
                            The quality of workers is consistently high, and the platform makes scheduling and payments
                            so simple. It's saved us countless hours."</p>
                        <div class="text-warning mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small class="text-muted">Verified review - Multiple maintenance jobs</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <!-- Guarantee Section -->
    <div class="container-fluid py-5 guarantee-section text-white" style="background-color: #00B074;">
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="pe-lg-5">
                        <h2 class="mb-3">Our 100% Satisfaction Guarantee</h2>
                        <p class="lead mb-4">We stand behind every job posted on U4ME. If you're not completely
                            satisfied with the work, we'll help make it right or refund your payment.</p>
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <span class="guarantee-badge"><i class="fas fa-check-circle text-primary me-1"></i> Quality
                                work guaranteed</span>
                            <span class="guarantee-badge"><i class="fas fa-check-circle text-primary me-1"></i> On-time
                                service</span>
                            <span class="guarantee-badge"><i class="fas fa-check-circle text-primary me-1"></i> Fair
                                pricing</span>
                            <span class="guarantee-badge"><i class="fas fa-check-circle text-primary me-1"></i>
                                Background-checked workers</span>
                            <span class="guarantee-badge"><i class="fas fa-check-circle text-primary me-1"></i> 24/7
                                customer support</span>
                        </div>
                        <!-- <a href="guarantee.html" class="btn btn-light btn-lg px-4">Learn More About Our Guarantee</a> -->
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="img/about-2.jpg" width="300" alt="Satisfaction Guarantee" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <!-- Guarantee End -->

    <!-- CTA Section -->
    <div class="container-fluid py-5 bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h2 class="mb-3">Ready to Find Reliable Help?</h2>
                    <p class="lead mb-0">Join thousands of satisfied employers who found quality workers through U4ME
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column flex-lg-row gap-3">
                        <a href="jobaposting.html" class="btn btn-light btn-lg px-4">Post a Job - It's Free</a>
                        <a href="contact.html" class="btn btn-outline-light btn-lg px-4">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CTA End -->

    <!-- Footer Start -->
    <footer class="container-fluid footer" style="background-color: #363949;">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-about">
                        <img src="img/about-2.jpg" alt="U4ME Logo" height="40" class="mb-3">
                        <p class="text-white-50 mb-4">U4ME connects employers with trusted, skilled professionals for
                            all home and business service needs. Quality guaranteed.</p>
                        <div class="d-flex pt-2">
                            <a class="social-icon" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="social-icon" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="social-icon" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="social-icon" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="social-icon" href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-links">
                        <h5 class="text-white">For Employers</h5>
                        <a href="how-it-works.html">How It Works</a>
                        <a href="pricing.html">Pricing Plans</a>
                        <a href="workers.html">Browse Workers</a>
                        <a href="success-stories.html">Success Stories</a>
                        <a href="resources.html">Employer Resources</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-links">
                        <h5 class="text-white">Categories</h5>
                        <a href="workers.html?category=plumbing">Plumbers</a>
                        <a href="workers.html?category=electrical">Electricians</a>
                        <a href="workers.html?category=cleaning">Cleaners</a>
                        <a href="workers.html?category=driving">Drivers</a>
                        <a href="workers.html?category=technicians">Technicians</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-links">
                        <h5 class="text-white">Company</h5>
                        <a href="about.html">About Us</a>
                        <a href="blog.html">Blog</a>
                        <a href="careers.html">Careers</a>
                        <a href="press.html">Press</a>
                        <a href="contact.html">Contact</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-links">
                        <h5 class="text-white">Support</h5>
                        <a href="help-center.html">Help Center</a>
                        <a href="faq.html">FAQs</a>
                        <a href="safety.html">Safety</a>
                        <a href="terms.html">Terms</a>
                        <a href="privacy.html">Privacy</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <small class="text-white-50">&copy;
                            <script>document.write(new Date().getFullYear())</script> U4ME. All rights reserved.
                        </small>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <small class="text-white-50">
                            <a href="terms.html" class="text-white-50 me-3">Terms of Service</a>
                            <a href="privacy.html" class="text-white-50 me-3">Privacy Policy</a>
                            <a href="cookies.html" class="text-white-50">Cookie Policy</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Back to top button
        $(window).scroll(function () {
            if ($(this).scrollTop() > 300) {
                $('.back-to-top').addClass('active');
            } else {
                $('.back-to-top').removeClass('active');
            }
        });

        $('.back-to-top').click(function (e) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, '300');
        });

        // Navbar scroll effect
        $(window).scroll(function () {
            if ($(this).scrollTop() > 100) {
                $('.navbar').addClass('scrolled');
            } else {
                $('.navbar').removeClass('scrolled');
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("findWorkersBtn").addEventListener("click", function () {
                window.location.href = "job seekers.html"; // ✅ Redirect
            });
        });

    </script>
</body>

</html>