<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('icon3.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2c5530;
            --secondary: #4a7c59;
            --accent: #73a580;
            --gold: #d4af37;
            --light: #f8f9fa;
            --dark: #1a1f1c;
            --gradient: linear-gradient(135deg, #2c5530 0%, #4a7c59 50%, #73a580 100%);
            --gradient-gold: linear-gradient(135deg, #2c5530 0%, #4a7c59 50%, #d4af37 100%);
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }

        nav.navbar {
            background: var(--gradient);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            background: rgba(44, 85, 48, 0.95);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: #fff !important;
            display: flex;
            align-items: center;
            width: 4rem;
        }

        .navbar-brand i {
            margin-right: 10px;
            color: var(--gold);
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover:after,
        .nav-link.active:after {
            width: 100%;
        }

        section {
            display: none;
            min-height: 80vh;
            padding: 3rem 0;
        }

        section.active {
            display: block;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Luxury Hero Section */
        .hero {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        .carousel-item {
            height: 100vh;
            position: relative;
        }

        .carousel-item img {
            height: 100vh;
            object-fit: cover;
            filter: brightness(0.7);
        }

        .carousel-caption {
            top: 50%;
            transform: translateY(-50%);
            bottom: initial;
            text-align: center;
            z-index: 10;
        }

        .carousel-caption h1 {
            font-size: 4rem;
            font-weight: 700;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }

        .carousel-caption p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
        }

        .btn-luxury {
            background: var(--gradient-gold);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-luxury:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
        }

        /* Luxury Job Cards */
        .job-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .job-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .job-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .job-card .card-body {
            padding: 1.5rem;
        }

        .job-card .card-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .job-card .card-subtitle {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .job-card .card-text {
            color: #666;
            font-size: 0.9rem;
        }

        .job-card .card-footer {
            background: rgba(44, 85, 48, 0.05);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 0.75rem 1.5rem;
        }

        /* Luxury About Section */
        .about-section {
            background: var(--gradient);
            color: white;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }

        .about-section:before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.05);
            transform: rotate(30deg);
        }

        .about-content {
            position: relative;
            z-index: 2;
        }

        /* Luxury Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 3rem 0 1.5rem;
        }

        .footer-links h5 {
            color: var(--gold);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            color: white;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--gold);
            transform: translateY(-3px);
        }

        /* Luxury Filter Section */
        .filter-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
        }

        .filter-section label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .form-select,
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.25rem rgba(74, 124, 89, 0.25);
        }

        /* Luxury Stats Section */
        .stats-section {
            background: white;
            padding: 4rem 0;
        }

        .stat-box {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-box i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .stat-box h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-box p {
            color: #666;
            font-weight: 500;
        }

        /* Luxury Testimonials */
        .testimonial-section {
            background: var(--light);
            padding: 5rem 0;
        }

        .testimonial-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin: 1rem;
            position: relative;
        }

        .testimonial-card:before {
            content: "";
            position: absolute;
            top: -20px;
            left: 20px;
            font-size: 5rem;
            color: var(--accent);
            opacity: 0.2;
            font-family: Georgia, serif;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: #555;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .testimonial-author img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        .author-info h5 {
            margin: 0;
            color: var(--primary);
        }

        .author-info p {
            margin: 0;
            color: #777;
            font-size: 0.9rem;
        }

        /* Professional Slider Styles */
        .professional-slider {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        .slider-container {
            height: 100%;
            position: relative;
        }

        .slider-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.2s ease, transform 1.2s ease;
            transform: translateX(100%);
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .slider-slide.active {
            opacity: 1;
            transform: translateX(0);
            z-index: 2;
        }

        .slider-slide.prev {
            transform: translateX(-100%);
            z-index: 1;
        }

        .slider-content {
            text-align: center;
            color: white;
            max-width: 800px;
            padding: 0 20px;
            position: relative;
            z-index: 3;
        }

        .slider-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
            letter-spacing: 1px;
            animation: fadeInUp 1s ease-out;
        }

        .slider-content p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .slider-content .btn-luxury {
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .slider-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .slider-nav {
            position: absolute;
            bottom: 30px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            z-index: 10;
        }

        .slider-dots {
            display: flex;
            gap: 10px;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background: var(--gold);
            transform: scale(1.2);
        }

        .slider-arrows {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 30px;
            transform: translateY(-50%);
            z-index: 10;
        }

        .slider-arrow {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .slider-arrow:hover {
            background: var(--gold);
            transform: scale(1.1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .slider-content h1 {
                font-size: 2.5rem;
            }

            .slider-content p {
                font-size: 1.2rem;
            }

            .professional-slider {
                height: 70vh;
            }

            .slider-arrows {
                padding: 0 15px;
            }

            .slider-arrow {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                {{-- <i class="fas fa-rocket"></i> --}}

                <img src="{{ asset('icon3.png') }}" alt="Dream Job Placement" class="img-fluid me-1"> <span
                    class="d-none d-lg-inline">Dream Job Placement</span>
            </a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#" data-page="home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-page="jobs">Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-page="about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-page="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="active p-0">
        <!-- Professional Slider -->
        <div class="professional-slider">
            <div class="slider-container">
                <div class="slider-slide active"
                    style="background-image: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')">
                    <div class="slider-overlay"></div>
                    <div class="slider-content">
                        <h1>Find Your Dream Job Today</h1>
                        <p>Discover thousands of job opportunities with all the information you need.</p>
                        <a href="#" class="btn btn-luxury" data-page="jobs">Explore Jobs</a>
                    </div>
                </div>
                <div class="slider-slide"
                    style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')">
                    <div class="slider-overlay"></div>
                    <div class="slider-content">
                        <h1>Connect with Top Companies</h1>
                        <p>We partner with industry leaders to bring you the best opportunities.</p>
                        <a href="#" class="btn btn-luxury" data-page="jobs">View Openings</a>
                    </div>
                </div>
                <div class="slider-slide"
                    style="background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80')">
                    <div class="slider-overlay"></div>
                    <div class="slider-content">
                        <h1>Flexible Remote Positions</h1>
                        <p>Browse remote and hybrid roles that fit your lifestyle.</p>
                        <a href="#" class="btn btn-luxury" data-page="jobs">Search Remote</a>
                    </div>
                </div>
            </div>

            <div class="slider-arrows">
                <div class="slider-arrow prev-arrow">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <div class="slider-arrow next-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <div class="slider-nav">
                <div class="slider-dots">
                    <div class="slider-dot active" data-index="0"></div>
                    <div class="slider-dot" data-index="1"></div>
                    <div class="slider-dot" data-index="2"></div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-3 col-6 mb-4">
                        <div class="stat-box">
                            <i class="fas fa-briefcase"></i>
                            <h3>10,000+</h3>
                            <p>Job Openings</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="stat-box">
                            <i class="fas fa-building"></i>
                            <h3>2,500+</h3>
                            <p>Partner Companies</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="stat-box">
                            <i class="fas fa-user-tie"></i>
                            <h3>50,000+</h3>
                            <p>Successful Hires</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="stat-box">
                            <i class="fas fa-globe"></i>
                            <h3>15+</h3>
                            <p>Countries</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div class="testimonial-section">
            <div class="container">
                <h2 class="text-center text-primary mb-5">What Our Candidates Say</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-text">
                                "Dream Job Placement helped me find my dream job in just two weeks! The platform is
                                intuitive and
                                the opportunities are top-notch."
                            </div>
                            <div class="testimonial-author">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80"
                                    alt="Sarah Johnson">
                                <div class="author-info">
                                    <h5>Sarah Johnson</h5>
                                    <p>Product Manager at TechCorp</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-text">
                                "As a recent graduate, I was struggling to find entry-level positions. Dream Job
                                Placement
                                connected me with amazing opportunities."
                            </div>
                            <div class="testimonial-author">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80"
                                    alt="Michael Chen">
                                <div class="author-info">
                                    <h5>Michael Chen</h5>
                                    <p>Software Developer at InnovateTech</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-text">
                                "The remote job options on Dream Job Placement allowed me to continue my career while
                                traveling.
                                It changed my life!"
                            </div>
                            <div class="testimonial-author">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80"
                                    alt="Priya Sharma">
                                <div class="author-info">
                                    <h5>Priya Sharma</h5>
                                    <p>Digital Marketer at GlobalBrands</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="about-section">
            <div class="container about-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 class="mb-4">About Dream Job Placement</h2>
                        <p class="lead mb-4">Dream Job Placement is your premier destination for finding the perfect
                            job
                            opportunity. We connect talented professionals with leading companies across various
                            industries.</p>
                        <p>Our platform makes job searching simple, efficient, and effective. With advanced filtering
                            options, personalized recommendations, and a user-friendly interface, we've revolutionized
                            the way people find careers.</p>
                        <p>Founded in 2015, we've helped over 50,000 professionals find their dream jobs and partnered
                            with more than 2,500 companies worldwide.</p>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                            class="img-fluid rounded shadow-lg" alt="About Dream Job Placement">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="jobs">
        <div class="container">
            <h2 class="text-primary text-center mb-5">Job Openings</h2>

            <div class="filter-section">
                <div class="row g-3 justify-content-center">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Location</label>
                        <select id="locationFilter" class="form-select">
                            <option value="">All Locations</option>
                            <option>Mumbai</option>
                            <option>Pune</option>
                            <option>Bangalore</option>
                            <option>Delhi</option>
                            <option>Hyderabad</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Job Type</label>
                        <select id="typeFilter" class="form-select">
                            <option value="">All Types</option>
                            <option>Full-time</option>
                            <option>Part-time</option>
                            <option>Contract</option>
                            <option>Remote</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Department</label>
                        <select id="departmentFilter" class="form-select">
                            <option value="">All Departments</option>
                            <option>Engineering</option>
                            <option>Marketing</option>
                            <option>Sales</option>
                            <option>Design</option>
                            <option>HR</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Search</label>
                        <input id="searchFilter" type="text" class="form-control" placeholder="Search jobs...">
                    </div>

                    <div class="col-12 text-center mt-3">
                        <button class="btn btn-luxury px-5 fw-semibold" onclick="applyFilters()">Apply
                            Filters</button>
                    </div>
                </div>
            </div>

            <div id="jobsGrid" class="row g-4"></div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <h2 class="text-primary text-center mb-5">Contact Us</h2>
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <form>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-luxury px-5">Send Message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3"><img src="{{ asset('icon3.png') }}" alt="Dream Job Placement"
                            class="img-fluid me-1" style="width: 4rem;"> Dream Job Placement</h5>
                    <p>Your premier destination for finding the perfect job opportunity. We connect talented
                        professionals with leading companies worldwide.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Quick Links</h5>
                        <ul>
                            <li><a href="#" data-page="home">Home</a></li>
                            <li><a href="#" data-page="jobs">Jobs</a></li>
                            <li><a href="#" data-page="about">About</a></li>
                            <li><a href="#" data-page="contact">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Job Categories</h5>
                        <ul>
                            <li><a href="#">Technology</a></li>
                            <li><a href="#">Marketing</a></li>
                            <li><a href="#">Sales</a></li>
                            <li><a href="#">Design</a></li>
                            <li><a href="#">Finance</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Contact Info</h5>
                        <ul>
                            <li><i class="fas fa-map-marker-alt me-2"></i> 123 Business Ave, Suite 100</li>
                            <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                            <li><i class="fas fa-envelope me-2"></i> info@Dream Job Placement.com</li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <p>&copy; 2025 Dream Job Placement. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // PAGE SWITCHING
        const links = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('section');

        links.forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                links.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                const target = link.dataset.page;
                sections.forEach(sec => sec.classList.remove('active'));
                document.getElementById(target).classList.add('active');

                // If navigating to 'jobs' or 'home' (where the initial jobs display is)
                if (target === 'jobs') {
                    applyFilters();
                } else if (target === 'home') {
                    // Start the slider when navigating back to home
                    initSlider();
                }

                // Scroll to top when switching pages
                window.scrollTo(0, 0);
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // JOB DATA
        const jobsData = [{
                id: 1,
                title: "Senior Software Engineer",
                company: "Tech Solutions Pvt Ltd",
                location: "Pune",
                type: "Full-time",
                department: "Engineering",
                experience: "5+ years",
                package: "₹12-18 LPA",
                workingType: "On-site",
                description: "We are looking for an experienced software engineer to join our team and help build scalable apps."
            },
            {
                id: 2,
                title: "Digital Marketing Manager",
                company: "Creative Minds Agency",
                location: "Mumbai",
                type: "Full-time",
                department: "Marketing",
                experience: "3-5 years",
                package: "₹6-10 LPA",
                workingType: "Hybrid",
                description: "Lead our digital marketing initiatives and drive growth through innovative campaigns."
            },
            {
                id: 3,
                title: "UI/UX Designer",
                company: "Design Studio Co",
                location: "Bangalore",
                type: "Remote",
                department: "Design",
                experience: "2-4 years",
                package: "₹5-8 LPA",
                workingType: "Remote",
                description: "Create beautiful and intuitive user interfaces for web and mobile applications."
            },
            {
                id: 4,
                title: "Sales Executive",
                company: "Global Sales Inc",
                location: "Delhi",
                type: "Contract",
                department: "Sales",
                experience: "1-3 years",
                package: "₹4-7 LPA",
                workingType: "On-site",
                description: "Drive new business acquisition and manage client relationships."
            },
            {
                id: 5,
                title: "HR Specialist",
                company: "PeopleFirst",
                location: "Hyderabad",
                type: "Full-time",
                department: "HR",
                experience: "4+ years",
                package: "₹7-11 LPA",
                workingType: "Hybrid",
                description: "Manage recruitment, employee relations, and compliance programs."
            },
            {
                id: 6,
                title: "Data Scientist",
                company: "Analytics Pro",
                location: "Bangalore",
                type: "Full-time",
                department: "Engineering",
                experience: "3-6 years",
                package: "₹10-15 LPA",
                workingType: "Remote",
                description: "Apply machine learning algorithms to solve complex business problems."
            }
        ];

        function displayJobs(jobs) {
            const grid = document.getElementById('jobsGrid');
            if (jobs.length === 0) {
                grid.innerHTML =
                    `<div class="text-center text-muted py-5"><i class="fas fa-search fa-3x mb-3"></i><h4>No jobs found matching your criteria.</h4></div>`;
                return;
            }
            grid.innerHTML = jobs.map(job => `
                <div class="col-md-6 col-lg-4">
                    <div class="card job-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">${job.title}</h5>
                            <h6 class="card-subtitle mb-2">${job.company}</h6>
                            <p class="small mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i> ${job.location} | 
                                <i class="fas fa-briefcase text-primary me-1"></i> ${job.type} | 
                                <i class="fas fa-building text-primary me-1"></i> ${job.department}
                            </p>
                            <p class="text-secondary small mb-2">
                                <i class="fas fa-clock text-primary me-1"></i> ${job.experience} | 
                                <i class="fas fa-money-bill-wave text-primary me-1"></i> ${job.package} | 
                                <i class="fas fa-laptop-house text-primary me-1"></i> ${job.workingType}
                            </p>
                            <p class="card-text">${job.description}</p>
                            <button class="btn btn-luxury w-100 mt-auto" onclick="applyJob(${job.id})">Apply Now</button>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted"><i class="far fa-clock me-1"></i> Posted: 5 days ago</small>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function applyFilters() {
            const loc = document.getElementById('locationFilter').value;
            const type = document.getElementById('typeFilter').value;
            const dept = document.getElementById('departmentFilter').value;
            const search = document.getElementById('searchFilter').value.toLowerCase();

            const filtered = jobsData.filter(job =>
                (!loc || job.location === loc) &&
                (!type || job.type === type) &&
                (!dept || job.department === dept) &&
                (!search ||
                    job.title.toLowerCase().includes(search) ||
                    job.company.toLowerCase().includes(search) ||
                    job.description.toLowerCase().includes(search))
            );
            displayJobs(filtered);
        }

        function applyJob(id) {
            const job = jobsData.find(j => j.id === id);
            alert(`✅ You applied for ${job.title} at ${job.company}!\nWe'll contact you soon.`);
        }

        // Professional Slider Functionality
        function initSlider() {
            const slides = document.querySelectorAll('.slider-slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevArrow = document.querySelector('.prev-arrow');
            const nextArrow = document.querySelector('.next-arrow');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                // Remove active class from all slides and dots
                slides.forEach(slide => slide.classList.remove('active', 'prev'));
                dots.forEach(dot => dot.classList.remove('active'));

                // Set previous slide
                const prevIndex = (index - 1 + slides.length) % slides.length;
                slides[prevIndex].classList.add('prev');

                // Set active slide and dot
                slides[index].classList.add('active');
                dots[index].classList.add('active');

                currentSlide = index;
            }

            function nextSlide() {
                showSlide((currentSlide + 1) % slides.length);
            }

            function prevSlide() {
                showSlide((currentSlide - 1 + slides.length) % slides.length);
            }

            function goToSlide(index) {
                showSlide(index);
                resetInterval();
            }

            function resetInterval() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            }

            // Event listeners
            nextArrow.addEventListener('click', () => {
                nextSlide();
                resetInterval();
            });

            prevArrow.addEventListener('click', () => {
                prevSlide();
                resetInterval();
            });

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    const index = parseInt(dot.getAttribute('data-index'));
                    goToSlide(index);
                });
            });

            // Start the interval
            resetInterval();
        }

        // Initialize display and slider on load
        document.addEventListener('DOMContentLoaded', () => {
            // Display all jobs initially on the 'jobs' section
            displayJobs(jobsData);

            // Initialize the professional slider
            initSlider();

            // Add scroll effect to navbar
            window.dispatchEvent(new Event('scroll'));
        });
    </script>
</body>

</html>
