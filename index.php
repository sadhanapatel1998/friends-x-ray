<?php
ob_start();
// include 'includes/data.php';
// include_once 'includes/seo.php';
?>

<main>
    <!-- 1. Commented Out Hero Banner Slider (Preserved as Requested)
    <section class="emron-hero">
        <div class="swiper hero-banner-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide hero-banner-slide">
                    <img src="assets/images/hero/banner-1.jpg" onerror="this.style.display='none';"
                        alt="Modern diagnostic and medical imaging suite at Friends X-Ray Centre">
                </div>
                <div class="swiper-slide hero-banner-slide">
                    <img src="assets/images/hero/banner-2.jpg" onerror="this.style.display='none';"
                        alt="Advanced diagnostic scanning room at Friends X-Ray Centre">
                </div>
            </div>
        </div>
        <div class="hero-banner-nav">
            <button type="button" class="hero-slider-btn hero-banner-prev" aria-label="Previous slide"><i
                    class="bi bi-chevron-left"></i></button>
            <div class="swiper-pagination hero-banner-pagination"></div>
            <button type="button" class="hero-slider-btn hero-banner-next" aria-label="Next slide"><i
                    class="bi bi-chevron-right"></i></button>
        </div>
    </section>
    -->

    <!-- 1. Emron-Style Full-Bleed Hero Section -->
    <section class="emron-ref-hero" style="background-image: url('https://www.diagnopein.com/img/BlogImages/Why%20You%20Need%20MRI%20ORBIT%20%20(1)%20Done%20.jpg'), linear-gradient(135deg, #091E36 0%, #102D50 60%, #164476 100%);">
        <div class="emron-ref-hero-overlay"></div>
        <div class="container">
            <div class="row align-items-center justify-content-between g-4">
                <!-- Left Column: Headline, Copy, CTAs & Stacked Trust Badges -->
                <div class="col-lg-7 text-center text-lg-start" data-aos="fade-up">
                    <span class="emron-hero-kicker">Diagnostics &amp; Imaging • Shakurpur, New Delhi</span>
                    <h1 class="emron-hero-title"
                        data-typed-headings='["Advanced Diagnostics.\nTrusted Healthcare.","Precision Imaging.\nCompassionate Care.","Reliable Reports.\nPatient-First Support."]'>
                        <span class="hero-typed-text">Advanced Diagnostics.<br>Trusted Healthcare.</span><span class="hero-typed-cursor" aria-hidden="true"></span>
                    </h1>
                    <p class="emron-hero-desc mx-auto mx-lg-0">
                        Experience reliable diagnostic and imaging services with a commitment to quality, accuracy and compassionate patient care.
                    </p>

                    <!-- <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-4">
                        <a href="appointment.html" class="btn-fx btn-fx-teal">
                            Book an Appointment
                        </a>
                        <a href="services.html" class="emron-hero-link">
                            Explore Our Services <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div> -->

                    <!-- Stacked White Pill Trust Badges (Desktop/Tablet) -->
                    <div class="hero-trust-stack d-none d-md-flex">
                        <span class="hero-trust-pill-white">
                            <i class="bi bi-check-circle-fill text-dark"></i>
                            NABH Accredited Centre
                        </span>
                        <span class="hero-trust-pill-white">
                            <i class="bi bi-check-circle-fill" style="color: var(--fx-teal);"></i>
                            NABL Accredited Laboratory
                        </span>
                        <span class="hero-trust-pill-white">
                            <i class="bi bi-check-circle-fill text-warning"></i>
                            QCI Recommended Centre
                        </span>
                    </div>
                </div>

                <!-- Right Column: Floating Request a Call Card -->
                <div class="col-lg-4 d-none d-lg-block" data-aos="fade-left" data-aos-delay="100">
                    <div class="hero-request-card ms-auto">
                        <h3>Request a call</h3>
                        <p class="small text-muted mb-3">
                            Please fill your information so we can get in touch with you.
                        </p>

                        <form class="needs-validation-fx" novalidate>
                            <div class="mb-2">
                                <label for="heroCallName" class="form-label small fw-semibold mb-1">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control hero-input" id="heroCallName" placeholder="Your full name" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="mb-2">
                                <label for="heroCallPhone" class="form-label small fw-semibold mb-1">Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control hero-input" id="heroCallPhone" placeholder="+91 98105 33520" required>
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>
                            <div class="mb-3">
                                <label for="heroCallEmail" class="form-label small fw-semibold mb-1">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control hero-input" id="heroCallEmail" placeholder="name@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <button type="submit" class="btn-fx btn-fx-teal w-100">
                                Request A Call
                            </button>
                            <div class="alert alert-info mt-2 mb-0 py-2 px-3 small d-none form-integration-notice" role="alert">
                                Validation passed — connect backend API for live callback requests, or call <a href="tel:+919810533520" class="alert-link">+91 98105 33520</a>.
                            </div>
                        </form>
                    </div>

                    <!-- <div class="hero-video-note ms-auto mt-3">
                        <a href="about.php" class="hero-play-btn" aria-label="Discover Our Centre">
                            <i class="bi bi-play-fill"></i>
                        </a>
                        <span>Modern, compassionate diagnostic care — clear, accurate, and patient-centred.</span>
                    </div> -->
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Accreditation Logo Marquee -->
    <!-- <section class="marquee-section" aria-label="Recognized Accreditations">
        <div class="container">
            <p class="marquee-label">Our Accreditations &amp; Quality Standards</p>
        </div>
        <div class="marquee-track-wrap">
            <div class="marquee-track">
                <div class="marquee-logo-item">
                    <img src="assets/images/logo-nabh.svg" alt="NABH Accredited Centre">
                    <span class="marquee-logo-text">NABH Accredited Centre</span>
                </div>
                <div class="marquee-logo-item">
                    <img src="assets/images/logo-nabl.svg" alt="NABL Accredited Laboratory">
                    <span class="marquee-logo-text">NABL Accredited Laboratory</span>
                </div>
                <div class="marquee-logo-item">
                    <img src="assets/images/logo-qci.svg" alt="QCI Recommended Centre">
                    <span class="marquee-logo-text">QCI Recommended Centre</span>
                </div>
                <div class="marquee-logo-item">
                    <img src="assets/images/logo-ansi.svg" alt="ANSI Quality Alignment">
                    <span class="marquee-logo-text">ANSI Standards</span>
                </div>
                <div class="marquee-logo-item" aria-hidden="true">
                    <img src="assets/images/logo-nabh.svg" alt="">
                    <span class="marquee-logo-text">NABH Accredited Centre</span>
                </div>
                <div class="marquee-logo-item" aria-hidden="true">
                    <img src="assets/images/logo-nabl.svg" alt="">
                    <span class="marquee-logo-text">NABL Accredited Laboratory</span>
                </div>
                <div class="marquee-logo-item" aria-hidden="true">
                    <img src="assets/images/logo-qci.svg" alt="">
                    <span class="marquee-logo-text">QCI Recommended Centre</span>
                </div>
                <div class="marquee-logo-item" aria-hidden="true">
                    <img src="assets/images/logo-ansi.svg" alt="">
                    <span class="marquee-logo-text">ANSI Standards</span>
                </div>
            </div>
        </div>
    </section> -->

    <!-- 3. Emron About Us Section + 4-Column Stat/Highlight Strip -->
    <section id="about" class="section-pad">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="emron-about-photo-wrap">
                        <img src="assets/images/about-centre.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Friends X-Ray Centre Reception and Lounge">
                        <div class="emron-about-pill">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>NABH &amp; NABL Quality Focus</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <span class="emron-eyebrow">About Us</span>
                    <h2 class="section-title">Where Quality Diagnostics Meet Compassionate Care</h2>
                    <p class="mb-4">
                        Friends X-Ray Centre – Diagnostics &amp; Imaging is committed to providing dependable diagnostic
                        services with a focus on quality, patient comfort and professional standards.
                    </p>

                    <div class="emron-info-strip tint-blue">
                        <div class="emron-info-strip-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h4>Quality-Driven Diagnostic Protocols</h4>
                            <p>Structured imaging and laboratory procedures aligned with recognized healthcare
                                standards.</p>
                        </div>
                    </div>

                    <div class="emron-info-strip tint-warm mb-4">
                        <div class="emron-info-strip-icon"><i class="bi bi-heart-pulse"></i></div>
                        <div>
                            <h4>Patient Comfort &amp; Clear Guidance</h4>
                            <p>Respectful care, transparent preparation instructions, and attentive front-desk support.
                            </p>
                        </div>
                    </div>

                    <a href="about.html" class="btn-fx btn-fx-teal">
                        Discover Our Centre
                    </a>
                </div>
            </div>

            <!-- 4-Column Highlight Bar (Matching Emron's 4-Column Row Below About) -->
            <div class="about-stat-bar">
                <div class="row g-4">
                    <div class="col-6 col-lg-3">
                        <div class="about-stat-item">
                            <div class="about-stat-value">NABH</div>
                            <div class="about-stat-label">Accredited Centre</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="about-stat-item">
                            <div class="about-stat-value is-teal">NABL</div>
                            <div class="about-stat-label">Accredited Laboratory</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="about-stat-item">
                            <div class="about-stat-value">QCI</div>
                            <div class="about-stat-label">Recommended Centre</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="about-stat-item">
                            <div class="about-stat-value is-teal">
                                <span data-counter="4.4" data-decimals="1">4.4</span> ★
                            </div>
                            <div class="about-stat-label">Google Rating (<span data-counter="152"
                                    data-decimals="0">152</span> Ref. Reviews)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Emron 3-Column Split Feature Section -->
    <section class="section-pad pt-0">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="d-flex flex-column justify-content-center h-100 pe-lg-3">
                        <span class="emron-eyebrow">Our Commitment</span>
                        <h2 class="section-title">Dedicated to Accurate Diagnostics, Every Day</h2>
                        <p class="mb-4">
                            Located in Shakurpur Village, New Delhi, Friends X-Ray Centre supports patients and
                            referring physicians with clear imaging, clean facilities, and dependable coordination.
                        </p>
                        <div>
                            <a href="appointment.html" class="btn-fx btn-fx-teal">Book Appointment</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
                    <div class="vision-photo-card">
                        <img src="assets/images/why-choose-us.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Diagnostic consultation at Friends X-Ray Centre">
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
                    <div class="vision-side-card">
                        <div>
                            <div class="service-icon-box"><i class="bi bi-clipboard2-pulse"></i></div>
                            <h3 class="h4 mb-3">Patient-First Diagnostic Care</h3>
                            <p>
                                From scheduling your visit to collecting your reports, our team ensures every step is
                                calm, clear, and well-assisted.
                            </p>
                        </div>
                        <a href="services.html" class="service-read-more">
                            Explore Services <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Our Diagnostic Services (Emron 3-Column Grid with Featured Teal Card) -->
    <section id="services" class="section-pad bg-light-fx">
        <div class="container">
            <div class="row align-items-end mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="emron-eyebrow">Our Diagnostic Services</span>
                    <h2 class="section-title mb-0">Comprehensive Diagnostic &amp; Imaging Services</h2>
                </div>
                <div class="col-lg-5" data-aos="fade-up">
                    <p class="mb-3">
                        Access diagnostic services designed to support accurate medical evaluation and informed
                        healthcare decisions. <span class="small text-muted">(Proposed categories — confirm availability
                            on enquiry.)</span>
                    </p>
                    <a href="services.html" class="btn-fx btn-fx-teal">All Services</a>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up">
                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
                        <div class="service-icon-box"><i class="fa-solid fa-x-ray"></i></div>
                        <span class="service-tag">Proposed Category</span>
                        <h3>X-Ray</h3>
                        <p>Digital radiographic imaging designed to support clear skeletal, chest, and routine
                            diagnostic assessment.</p>
                        <a href="service-details.html?service=x-ray" class="service-read-more">Read More <i
                                class="bi bi-arrow-right"></i></a>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="service-card is-featured">
                        <div class="service-icon-box"><i class="fa-solid fa-wave-square"></i></div>
                        <span class="service-tag">Proposed Category</span>
                        <h3>Ultrasound</h3>
                        <p>Non-invasive sonography services for abdominal, pelvic, and soft-tissue diagnostic
                            evaluation.</p>
                        <a href="service-details.html?service=ultrasound" class="service-read-more">Read More <i
                                class="bi bi-arrow-right"></i></a>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
                        <div class="service-icon-box"><i class="fa-solid fa-circle-radiation"></i></div>
                        <span class="service-tag">Proposed Category</span>
                        <h3>CT Scan</h3>
                        <p>Cross-sectional computed tomography imaging to assist clinicians with detailed internal
                            visualization.</p>
                        <a href="service-details.html?service=ct-scan" class="service-read-more">Read More <i
                                class="bi bi-arrow-right"></i></a>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
                        <div class="service-icon-box"><i class="fa-solid fa-magnet"></i></div>
                        <span class="service-tag">Proposed Category</span>
                        <h3>MRI</h3>
                        <p>Magnetic resonance imaging for detailed neurological, joint, and soft-tissue diagnostic
                            review.</p>
                        <a href="service-details.html?service=mri" class="service-read-more">Read More <i
                                class="bi bi-arrow-right"></i></a>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
                        <div class="service-icon-box"><i class="fa-solid fa-microscope"></i></div>
                        <span class="service-tag">Proposed Category</span>
                        <h3>Pathology</h3>
                        <p>Laboratory sample analysis and routine blood investigations guided by quality laboratory
                            standards.</p>
                        <a href="service-details.html?service=pathology" class="service-read-more">Read More <i
                                class="bi bi-arrow-right"></i></a>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="service-card">
                        <div class="service-icon-box"><i class="fa-solid fa-heart-pulse"></i></div>
                        <span class="service-tag">Proposed Category</span>
                        <h3>ECG &amp; Health Checkups</h3>
                        <p>Electrocardiogram testing, digital imaging, and preventive health checkup enquiries.</p>
                        <a href="service-details.html?service=ecg" class="service-read-more">Read More <i
                                class="bi bi-arrow-right"></i></a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Why Choose Us (Emron Bento Grid + Accordion) -->
    <section id="why-choose-us" class="section-pad">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="assets/images/about-lab.jpg"
                                onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                alt="Laboratory testing at Friends X-Ray Centre" class="bento-tile-img">
                        </div>
                        <div class="col-6">
                            <div class="bento-tile-card">
                                <div class="service-icon-box mb-3"><i class="bi bi-award"></i></div>
                                <h4 class="h5">Quality Standards</h4>
                                <p class="small mb-0">Aligned with NABH, NABL, and QCI quality benchmarks.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bento-tile-card">
                                <div class="service-icon-box mb-3"><i class="bi bi-heart"></i></div>
                                <h4 class="h5">Patient-Centred</h4>
                                <p class="small mb-0">Calm, hygienic rooms and clear preparation guidance.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <img src="assets/images/gallery-ultrasound.jpg"
                                onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                alt="Ultrasound and ECG Room" class="bento-tile-img">
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <span class="emron-eyebrow">Why Choose Us</span>
                    <h2 class="section-title">Your Health Is Our Highest Priority</h2>
                    <p class="mb-4">
                        Every diagnostic visit is supported by four core pillars focused on quality, safety, and patient
                        comfort.
                    </p>

                    <div class="accordion emron-accordion" id="whyAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#whyOne" aria-expanded="true">
                                    01. Quality Standards
                                </button>
                            </h3>
                            <div id="whyOne" class="accordion-collapse collapse show" data-bs-parent="#whyAccordion">
                                <div class="accordion-body">
                                    Disciplined diagnostic and laboratory workflows aligned with NABH, NABL, and QCI
                                    quality frameworks.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#whyTwo">
                                    02. Advanced Diagnostic Facilities
                                </button>
                            </h3>
                            <div id="whyTwo" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                                <div class="accordion-body">
                                    Clean, modern diagnostic rooms maintained to support accurate imaging and laboratory
                                    procedures.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#whyThree">
                                    03. Patient-Centred Care
                                </button>
                            </h3>
                            <div id="whyThree" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                                <div class="accordion-body">
                                    Courteous staff who guide you through test preparation, comfort, and scheduling
                                    without rush.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#whyFour">
                                    04. Professional Diagnostic Support
                                </button>
                            </h3>
                            <div id="whyFour" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                                <div class="accordion-body">
                                    Dedicated front-desk assistance for patients and referring doctors from enquiry
                                    through report collection.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. How It Works (Emron Staggered 4-Step Process) -->
    <section id="how-it-works" class="section-pad bg-light-fx">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;" data-aos="fade-up">
                <span class="emron-eyebrow">How It Works</span>
                <h2 class="section-title">Your Diagnostic Journey Made Simple</h2>
                <p class="section-subtitle mx-auto">
                    Four clear steps from scheduling your appointment to receiving your diagnostic reports.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="emron-step-col">
                        <div class="emron-step-badge">01</div>
                        <div class="emron-step-card">
                            <h4>Book Your Appointment</h4>
                            <p>Call +91 98105 33520 or send an enquiry online to confirm your slot.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="emron-step-col">
                        <div class="emron-step-card">
                            <h4>Visit Our Diagnostic Centre</h4>
                            <p>Arrive at Yadav Market, Shakurpur Village with your prescription.</p>
                        </div>
                        <div class="emron-step-badge">02</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="emron-step-col">
                        <div class="emron-step-badge">03</div>
                        <div class="emron-step-card">
                            <h4>Complete Your Diagnostic Test</h4>
                            <p>Our trained team guides you comfortably through your scheduled test.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="emron-step-col">
                        <div class="emron-step-card">
                            <h4>Receive Your Reports</h4>
                            <p>Collect your diagnostic reports at our centre or enquire for digital delivery.</p>
                        </div>
                        <div class="emron-step-badge">04</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Patient Testimonials (Emron Bento Grid) -->
    <section id="testimonials" class="section-pad">
        <div class="container">
            <div class="row align-items-end mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="emron-eyebrow">Patient Stories</span>
                    <h2 class="section-title mb-0">What Our Patients Say</h2>
                </div>
                <div class="col-lg-5 text-lg-end" data-aos="fade-up">
                    <a href="https://www.google.com/maps/search/?api=1&query=Friends+X-Ray+Centre+Shakurpur+New+Delhi+110034"
                        target="_blank" rel="noopener noreferrer" class="btn-fx btn-fx-teal">
                        Google Reviews
                    </a>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up">
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4 h-100">
                        <div class="testimonial-card">
                            <div class="star-row mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i>
                            </div>
                            <p class="small fst-italic mb-3">“Verified patient review slot — ready to display approved
                                patient feedback from Google Reviews.”</p>
                            <strong class="d-block small">Verified Google Review</strong>
                            <span class="text-muted" style="font-size: 0.78rem;">Name displayed upon approval</span>
                        </div>
                        <div class="testimonial-card">
                            <div class="star-row mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-half"></i>
                            </div>
                            <p class="small fst-italic mb-3">“Verified patient review slot — ready to display approved
                                patient feedback from Google Reviews.”</p>
                            <strong class="d-block small">Verified Google Review</strong>
                            <span class="text-muted" style="font-size: 0.78rem;">Name displayed upon approval</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="testimonial-center-card">
                        <img src="assets/images/about-centre.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Friends X-Ray Centre Patient Care">
                        <div>
                            <div class="d-flex justify-content-center align-items-baseline gap-2 mb-1">
                                <span class="h2 fw-bold mb-0 text-dark"><span data-counter="4.4"
                                        data-decimals="1">4.4</span> ★</span>
                                <span class="h4 fw-bold mb-0" style="color: var(--fx-teal);"><span data-counter="152"
                                        data-decimals="0">152</span> Reviews</span>
                            </div>
                            <p class="small text-muted mb-0">Client-provided Google rating reference (subject to
                                verification)</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4 h-100">
                        <div class="testimonial-card">
                            <div class="star-row mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i>
                            </div>
                            <p class="small fst-italic mb-3">“Verified patient review slot — ready to display approved
                                patient feedback from Google Reviews.”</p>
                            <strong class="d-block small">Verified Google Review</strong>
                            <span class="text-muted" style="font-size: 0.78rem;">Name displayed upon approval</span>
                        </div>
                        <div class="testimonial-card">
                            <div class="star-row mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i>
                            </div>
                            <p class="small fst-italic mb-3">“Verified patient review slot — ready to display approved
                                patient feedback from Google Reviews.”</p>
                            <strong class="d-block small">Verified Google Review</strong>
                            <span class="text-muted" style="font-size: 0.78rem;">Name displayed upon approval</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Health Packages (Emron 3-Column Pricing with Tall Navy Center Card) -->
    <section id="packages" class="section-pad bg-light-fx">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;" data-aos="fade-up">
                <span class="emron-eyebrow">Health Packages</span>
                <h2 class="section-title">Preventive Health Checkup Packages</h2>
                <p class="section-subtitle mx-auto">
                    Editable preventive checkup tiers. Contact our desk for exact test inclusions and current pricing.
                </p>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="package-card text-center">
                        <div class="package-icon-circle"><i class="bi bi-heart-pulse"></i></div>
                        <h3>Basic Health Checkup</h3>
                        <p class="small">Foundational preventive screening for routine wellness monitoring.</p>
                        <div class="package-price-label">Enquire for Price</div>
                        <ul class="package-list">
                            <li><i class="bi bi-check2-circle"></i><span>Test inclusions confirmed on enquiry</span>
                            </li>
                            <li><i class="bi bi-check2-circle"></i><span>Guided sample &amp; imaging scheduling</span>
                            </li>
                            <li><i class="bi bi-check2-circle"></i><span>Clear preparation instructions</span></li>
                        </ul>
                        <a href="appointment.html?package=Basic%20Health%20Checkup"
                            class="btn-fx btn-fx-teal w-100">Enquire Now</a>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="package-card featured text-center">
                        <div class="package-icon-circle"><i class="bi bi-shield-check"></i></div>
                        <h3>Comprehensive Health Checkup</h3>
                        <p class="small">Broader preventive evaluation for individuals seeking detailed routine
                            assessment.</p>
                        <div class="package-price-label">Enquire for Price</div>
                        <ul class="package-list">
                            <li><i class="bi bi-check2-circle"></i><span>Test inclusions confirmed on enquiry</span>
                            </li>
                            <li><i class="bi bi-check2-circle"></i><span>Coordinated lab &amp; diagnostic visits</span>
                            </li>
                            <li><i class="bi bi-check2-circle"></i><span>Dedicated front-desk assistance</span></li>
                            <li><i class="bi bi-check2-circle"></i><span>Structured report handover</span></li>
                        </ul>
                        <a href="appointment.html?package=Comprehensive%20Health%20Checkup"
                            class="btn-fx btn-fx-teal w-100">Enquire Now</a>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="package-card text-center">
                        <div class="package-icon-circle"><i class="bi bi-activity"></i></div>
                        <h3>Full Body Health Checkup</h3>
                        <p class="small">Extensive preventive checkup option tailored with our diagnostic team.</p>
                        <div class="package-price-label">Enquire for Price</div>
                        <ul class="package-list">
                            <li><i class="bi bi-check2-circle"></i><span>Test inclusions confirmed on enquiry</span>
                            </li>
                            <li><i class="bi bi-check2-circle"></i><span>Customisable to physician advice</span></li>
                            <li><i class="bi bi-check2-circle"></i><span>Structured report handover</span></li>
                        </ul>
                        <a href="appointment.html?package=Full%20Body%20Health%20Checkup"
                            class="btn-fx btn-fx-teal w-100">Enquire Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. Emron Rounded Dark CTA Banner -->
    <section class="section-pad pb-0">
        <div class="container">
            <div class="emron-cta-box"
                style="background-image: url('assets/images/gallery-mri-ct.jpg'), url('assets/images/placeholder-medical.svg');"
                data-aos="fade-up">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2>Take the Next Step Towards Better Health</h2>
                        <p class="mb-4">
                            Get in touch with Friends X-Ray Centre for diagnostic service enquiries and appointment
                            assistance.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="tel:+919810533520" class="btn-fx btn-fx-teal">
                                <i class="bi bi-telephone-fill"></i>
                                Call Now
                            </a>
                            <a href="appointment.html" class="btn-fx btn-fx-white">
                                Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. Emron 3-Card Gallery Highlights -->
    <section id="gallery" class="section-pad">
        <div class="container">
            <div class="row align-items-end mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="emron-eyebrow">Our Facility</span>
                    <h2 class="section-title mb-0">Centre &amp; Equipment Gallery</h2>
                </div>
                <div class="col-lg-5 text-lg-end" data-aos="fade-up">
                    <a href="gallery.html" class="btn-fx btn-fx-teal">View Full Gallery</a>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up">
                <div class="col-md-6 col-lg-4">
                    <div class="emron-gallery-card">
                        <a href="assets/images/about-centre.jpg" class="emron-gallery-thumb glightbox"
                            data-gallery="home-gallery" data-title="Reception &amp; Patient Lounge">
                            <img src="assets/images/about-centre.jpg"
                                onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                alt="Reception Area">
                            <span class="emron-gallery-tag">Reception</span>
                        </a>
                        <div class="emron-gallery-body">
                            <h4>Reception &amp; Patient Lounge</h4>
                            <p>Welcoming front-desk area designed for smooth check-in and comfortable waiting.</p>
                            <a href="assets/images/about-centre.jpg" class="service-read-more glightbox"
                                data-gallery="home-gallery-links">View Photo <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="emron-gallery-card">
                        <a href="assets/images/hero-imaging.jpg" class="emron-gallery-thumb glightbox"
                            data-gallery="home-gallery" data-title="Diagnostic Imaging Suite">
                            <img src="assets/images/hero-imaging.jpg"
                                onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                alt="Imaging Suite">
                            <span class="emron-gallery-tag">Imaging Room</span>
                        </a>
                        <div class="emron-gallery-body">
                            <h4>Diagnostic Imaging Suite</h4>
                            <p>Clean, modern imaging environment supporting X-Ray and diagnostic procedures.</p>
                            <a href="assets/images/hero-imaging.jpg" class="service-read-more glightbox"
                                data-gallery="home-gallery-links">View Photo <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="emron-gallery-card">
                        <a href="assets/images/about-lab.jpg" class="emron-gallery-thumb glightbox"
                            data-gallery="home-gallery" data-title="Clinical Pathology Laboratory">
                            <img src="assets/images/about-lab.jpg"
                                onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                alt="Clinical Laboratory">
                            <span class="emron-gallery-tag">Laboratory</span>
                        </a>
                        <div class="emron-gallery-body">
                            <h4>Clinical Pathology Laboratory</h4>
                            <p>Dedicated laboratory space maintained under quality-focused testing protocols.</p>
                            <a href="assets/images/about-lab.jpg" class="service-read-more glightbox"
                                data-gallery="home-gallery-links">View Photo <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. Contact & Appointment Enquiry Section -->
    <section id="contact" class="section-pad bg-light-fx">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;" data-aos="fade-up">
                <span class="emron-eyebrow">Contact Us</span>
                <h2 class="section-title">Visit Friends X-Ray Centre</h2>
                <p class="section-subtitle mx-auto">
                    Reach out to our team for diagnostic enquiries, directions, or appointment assistance.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="contact-card d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="h4 mb-3">Friends X-Ray Centre – Diagnostics &amp; Imaging</h3>
                            <div class="d-flex gap-3 mb-3">
                                <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                                <div>
                                    <strong class="d-block text-dark">Address</strong>
                                    <p class="mb-0">
                                        Yadav Market, WZ 2, Road No. 43,<br>
                                        Shakurpur Village, Shakurpur,<br>
                                        New Delhi, Delhi – 110034
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mb-4">
                                <i class="bi bi-telephone-fill text-primary fs-5"></i>
                                <div>
                                    <strong class="d-block text-dark">Phone</strong>
                                    <a href="tel:+919810533520" class="fw-semibold fs-5">+91 98105 33520</a>
                                </div>
                            </div>

                            <a href="https://www.google.com/maps/search/?api=1&query=Yadav+Market+WZ+2+Road+No+43+Shakurpur+Village+New+Delhi+110034"
                                target="_blank" rel="noopener noreferrer" class="btn-fx btn-fx-outline w-100 mb-4">
                                <i class="bi bi-map"></i> Get Directions
                            </a>
                        </div>

                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
                            <iframe title="Friends X-Ray Centre Location Map"
                                src="https://www.google.com/maps?q=Yadav+Market+WZ+2+Road+No+43+Shakurpur+New+Delhi+110034&output=embed"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="contact-card">
                        <h3 class="h4 mb-2">Appointment &amp; Diagnostic Enquiry</h3>
                        <p class="small text-muted mb-4">Fill in your details below or call <a
                                href="tel:+919810533520">+91 98105 33520</a> directly.</p>

                        <form class="needs-validation-fx" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="homeFullName" class="form-label fw-medium">Full Name *</label>
                                    <input type="text" class="form-control" id="homeFullName" required
                                        placeholder="Enter your full name">
                                    <div class="invalid-feedback">Please enter your full name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="homePhone" class="form-label fw-medium">Phone Number *</label>
                                    <input type="tel" class="form-control" id="homePhone" required
                                        placeholder="+91 98105 33520">
                                    <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="homeEmail" class="form-label fw-medium">Email Address</label>
                                    <input type="email" class="form-control" id="homeEmail"
                                        placeholder="name@example.com">
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="homeService" class="form-label fw-medium">Select Diagnostic Service
                                        *</label>
                                    <select class="form-select" id="homeService" required>
                                        <option value="" selected disabled>Choose a service...</option>
                                        <option value="X-Ray">X-Ray (Proposed Category)</option>
                                        <option value="Ultrasound">Ultrasound (Proposed Category)</option>
                                        <option value="CT Scan">CT Scan (Proposed Category)</option>
                                        <option value="MRI">MRI (Proposed Category)</option>
                                        <option value="Pathology">Pathology (Proposed Category)</option>
                                        <option value="ECG">ECG (Proposed Category)</option>
                                        <option value="Digital Imaging">Digital Imaging (Proposed Category)</option>
                                        <option value="Health Checkups">Health Checkups (Proposed Category)</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a diagnostic service.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="homeDate" class="form-label fw-medium">Preferred Date *</label>
                                    <input type="date" class="form-control" id="homeDate" required>
                                    <div class="invalid-feedback">Please select a preferred date.</div>
                                </div>
                                <div class="col-12">
                                    <label for="homeMessage" class="form-label fw-medium">Message</label>
                                    <textarea class="form-control" id="homeMessage" rows="3"
                                        placeholder="Share any test details or questions..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-fx btn-fx-teal">
                                        <i class="bi bi-send"></i> Submit Enquiry
                                    </button>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 d-none form-integration-notice" role="alert">
                                <strong>Validation Passed — Backend Integration Required:</strong> Connect a backend
                                endpoint or email API to process live submissions, or call <a href="tel:+919810533520"
                                    class="alert-link">+91 98105 33520</a> for immediate booking assistance.
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
$content = ob_get_clean();
require 'layout.php';
?>