@extends('website.app')

@section('content')
    <!-- Professional Slider -->
    <div class="professional-slider">
        <div class="slider-container">
            <div class="slider-slide active"
                style="background-image: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')">
                <div class="slider-overlay"></div>
                <div class="slider-content">
                    <h1>Find Your Dream Job Today</h1>
                    <p>Discover thousands of job opportunities with all the information you need.</p>
                    <a href="{{ route('jobs') }}" class="btn btn-luxury">Explore Jobs</a>
                </div>
            </div>
            <div class="slider-slide"
                style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')">
                <div class="slider-overlay"></div>
                <div class="slider-content">
                    <h1>Connect with Top Companies</h1>
                    <p>We partner with industry leaders to bring you the best opportunities.</p>
                    <a href="{{ route('jobs') }}" class="btn btn-luxury">View Openings</a>
                </div>
            </div>
            <div class="slider-slide"
                style="background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80')">
                <div class="slider-overlay"></div>
                <div class="slider-content">
                    <h1>Flexible Remote Positions</h1>
                    <p>Browse remote and hybrid roles that fit your lifestyle.</p>
                    <a href="{{ route('jobs') }}" class="btn btn-luxury">Search Remote</a>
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
                            "Dream Job Placement helped me find my dream job in just two weeks! The platform is intuitive and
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
                            "As a recent graduate, I was struggling to find entry-level positions. Dream Job Placement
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
                            "The remote job options on Dream Job Placement allowed me to continue my career while traveling.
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
@endsection

@section('scripts')
<script>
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

    // Initialize the professional slider
    document.addEventListener('DOMContentLoaded', function() {
        initSlider();
    });
</script>
@endsection