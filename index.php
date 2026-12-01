<?php
$pageTitle = "Home - TerraceCraft";
include 'header.php';
?>

<!-- SLIDER BANNER -->
<section class="slider">
    <div class="slider-container">
        <div class="slide active">
            <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1600" alt="Terrace Garden">
            <div class="slide-content">
                <h2>Transform Your Terrace into a Green Paradise</h2>
                <p>Beautiful terrace gardens that bring nature to your rooftop</p>
                <a href="services.php" class="btn">Explore Services</a>
            </div>
        </div>
        <div class="slide">
            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1600" alt="Rooftop Restaurant">
            <div class="slide-content">
                <h2>Premium Rooftop Restaurant Setups</h2>
                <p>Complete restaurant solutions for your terrace business</p>
                <a href="services.php" class="btn">View Details</a>
            </div>
        </div>
        <div class="slide">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600" alt="Terrace Decoration">
            <div class="slide-content">
                <h2>Stunning Terrace Decoration</h2>
                <p>Custom decoration for events, homes, and commercial spaces</p>
                <a href="services.php" class="btn">Get Started</a>
            </div>
        </div>
        <div class="slide">
            <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1600" alt="Complete Setup">
            <div class="slide-content">
                <h2>Complete Terrace Makeover</h2>
                <p>End-to-end solutions from design to execution</p>
                <a href="contact.php" class="btn">Contact Us</a>
            </div>
        </div>
    </div>

    <!-- Navigation Arrows -->
    <button class="slider-arrow prev" onclick="changeSlide(-1)">❮</button>
    <button class="slider-arrow next" onclick="changeSlide(1)">❯</button>

    <!-- Dots Indicator -->
    <div class="slider-dots">
        <span class="dot active" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
    </div>
</section>

<!-- INTRO SECTION -->
<section class="intro">
    <div class="container">
        <h2>Welcome to TerraceCraft</h2>
        <p class="center-text">We are your trusted mediator between you and expert builders. Whether you want a lush terrace garden, a cozy rooftop restaurant, or a complete terrace makeover — we make it happen with the right professionals.</p>

        <div class="features">
            <div class="feature-box">
                <div class="icon">🌱</div>
                <h3>Terrace Greenery</h3>
                <p>Beautiful garden setups with plants, planters, and natural aesthetics.</p>
            </div>
            <div class="feature-box">
                <div class="icon">🍽️</div>
                <h3>Rooftop Restaurants</h3>
                <p>Complete restaurant setup on your terrace with dining and ambiance.</p>
            </div>
            <div class="feature-box">
                <div class="icon">🏡</div>
                <h3>Terrace Decoration</h3>
                <p>Custom decoration for events, homes, and commercial spaces.</p>
            </div>
            <div class="feature-box">
                <div class="icon">🤝</div>
                <h3>Builder Tie-ups</h3>
                <p>We partner with verified builders to deliver quality work on time.</p>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-us">
    <div class="container">
        <h2>Why Choose Us?</h2>
        <div class="reasons">
            <div class="reason">
                <h3>✅ Trusted Builders</h3>
                <p>We work only with experienced and verified construction partners.</p>
            </div>
            <div class="reason">
                <h3>✅ End-to-End Service</h3>
                <p>From design to execution, we handle everything for you.</p>
            </div>
            <div class="reason">
                <h3>✅ Budget Friendly</h3>
                <p>Get the best deals through our builder network.</p>
            </div>
            <div class="reason">
                <h3>✅ Custom Designs</h3>
                <p>Every project is tailored to your taste and space.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta">
    <div class="container">
        <h2>Ready to Transform Your Terrace?</h2>
        <p>Contact us today and let's bring your dream rooftop to life.</p>
        <a href="contact.php" class="btn">Contact Us Now</a>
    </div>
</section>

<!-- SLIDER JAVASCRIPT -->
<script>
    let slideIndex = 1;
    let slideTimer;

    // Initialize slider
    showSlides(slideIndex);
    startAutoSlide();

    // Next/previous controls
    function changeSlide(n) {
        showSlides(slideIndex += n);
        resetAutoSlide();
    }

    // Thumbnail image controls
    function currentSlide(n) {
        showSlides(slideIndex = n);
        resetAutoSlide();
    }

    // Main slider function
    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("slide");
        let dots = document.getElementsByClassName("dot");

        if (n > slides.length) {
            slideIndex = 1
        }
        if (n < 1) {
            slideIndex = slides.length
        }

        // Hide all slides
        for (i = 0; i < slides.length; i++) {
            slides[i].classList.remove("active");
        }

        // Remove active class from all dots
        for (i = 0; i < dots.length; i++) {
            dots[i].classList.remove("active");
        }

        // Show current slide and activate current dot
        slides[slideIndex - 1].classList.add("active");
        dots[slideIndex - 1].classList.add("active");
    }

    // Auto-slide functionality
    function startAutoSlide() {
        slideTimer = setInterval(function() {
            changeSlide(1);
        }, 5000); // Change slide every 5 seconds
    }

    // Reset auto-slide timer
    function resetAutoSlide() {
        clearInterval(slideTimer);
        startAutoSlide();
    }

    // Pause auto-slide on hover
    document.querySelector('.slider').addEventListener('mouseenter', function() {
        clearInterval(slideTimer);
    });

    // Resume auto-slide on mouse leave
    document.querySelector('.slider').addEventListener('mouseleave', function() {
        startAutoSlide();
    });
</script>

<?php include 'footer.php'; ?>