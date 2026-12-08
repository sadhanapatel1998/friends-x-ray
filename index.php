<?php
ob_start();
require_once __DIR__ . '/includes/data.php';
// include_once 'includes/seo.php';
?>

<main>
    <!-- 1. Friends-Style Full-Bleed Hero Section -->
    <section class="friends-ref-hero"
        style="background-image: url('assets/images/hero/hero-bg-img.jpg'), linear-gradient(135deg, #091E36 0%, #102D50 60%, #164476 100%);">
        <div class="friends-ref-hero-overlay"></div>
        <div class="container">
            <div class="row align-items-center justify-content-between g-4">
                <!-- Left Column: Headline, Copy, CTAs & Stacked Trust Badges -->
                <div class="col-lg-7 text-center text-lg-start" data-aos="fade-up">
                    <span class="friends-hero-kicker">Diagnostics &amp; Imaging • Shakurpur, New Delhi</span>
                    <h1 class="friends-hero-title"
                        data-typed-headings='["Advanced Diagnostics.\nTrusted Healthcare.","Precision Imaging.\nCompassionate Care.","Reliable Reports.\nPatient-First Support."]'>
                        <span class="hero-typed-text">Advanced Diagnostics.<br>Trusted Healthcare.</span><span
                            class="hero-typed-cursor" aria-hidden="true"></span>
                    </h1>
                    <p class="friends-hero-desc mx-auto mx-lg-0">
                        Experience reliable diagnostic and imaging services with a commitment to quality, accuracy and
                        compassionate patient care.
                    </p>

                    <!-- <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-4">
                        <a href="appointment.html" class="btn-fx btn-fx-teal">
                            Book an Appointment
                        </a>
                        <a href="services.html" class="friends-hero-link">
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
                    </div>
                    <div class="hero-trust-stack d-none d-md-flex mt-3">
                        <span class="hero-trust-pill-white">
                            <i class="bi bi-check-circle-fill text-warning"></i>
                            QCI Recommended Centre
                        </span>
                        <span class="hero-trust-pill-white">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            ANSI Standards Alignment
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
                                <label for="heroCallName" class="form-label small fw-semibold mb-1">Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control hero-input" id="heroCallName"
                                    placeholder="Your full name" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="mb-2">
                                <label for="heroCallPhone" class="form-label small fw-semibold mb-1">Phone <span
                                        class="text-danger">*</span></label>
                                <input type="tel" class="form-control hero-input" id="heroCallPhone"
                                    placeholder="+91 98105 33520" required>
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>
                            <div class="mb-3">
                                <label for="heroCallEmail" class="form-label small fw-semibold mb-1">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control hero-input" id="heroCallEmail"
                                    placeholder="name@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <button type="submit" class="btn-fx btn-fx-teal w-100">
                                Request A Call
                            </button>
                            <div class="alert alert-info mt-2 mb-0 py-2 px-3 small d-none form-integration-notice"
                                role="alert">
                                Validation passed — connect backend API for live callback requests, or call <a
                                    href="tel:+919810533520" class="alert-link">+91 98105 33520</a>.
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

    <!-- 3. Friends About Us Section + 4-Column Stat/Highlight Strip -->
    <section id="about" class="section-pad">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="friends-about-photo-wrap">
                        <img src="assets/images/about/about-centre.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Friends X-Ray Centre Reception and Lounge">
                        <!-- <div class="friends-about-pill">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>NABH &amp; NABL Quality Focus</span>
                        </div> -->
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <span class="friends-eyebrow"><i class="bi bi-hospital-fill"></i> About Us</span>
                    <h2 class="section-title">Where Quality Diagnostics Meet Compassionate Care</h2>
                    <p class="mb-4">
                        Friends X-Ray Centre – Diagnostics &amp; Imaging is committed to providing dependable diagnostic
                        services with a focus on quality, patient comfort and professional standards.
                    </p>

                    <div class="friends-info-strip tint-blue">
                        <div class="friends-info-strip-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h4>Quality-Driven Diagnostic Protocols</h4>
                            <p>Structured imaging and laboratory procedures aligned with recognized healthcare
                                standards.</p>
                        </div>
                    </div>

                    <div class="friends-info-strip tint-warm mb-4">
                        <div class="friends-info-strip-icon"><i class="bi bi-heart-pulse"></i></div>
                        <div>
                            <h4>Patient Comfort &amp; Clear Guidance</h4>
                            <p>Respectful care, transparent preparation instructions, and attentive front-desk support.
                            </p>
                        </div>
                    </div>

                    <a href="about.php" class="btn-fx btn-fx-teal">
                        Discover Our Centre
                    </a>
                </div>
            </div>

            <div class="about-stat-bar" data-aos="fade-up">
                <div class="about-trust-dock">
                    <div class="row g-3 g-lg-0 align-items-center">
                        <div class="col-6 col-lg-3">
                            <div class="about-stat-item">
                                <div class="about-stat-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="m12 2 2.7 2.2 3.6.1.9 3.5 2.8 2.2-1.3 3.3.5 3.6-3.4 1.3-2 3-3.8-1.1-3.8 1.1-2-3-3.4-1.3.5-3.6L2 10l2.8-2.2.9-3.5 3.6-.1L12 2Z" />
                                        <path d="m8.5 12 2.3 2.3 4.7-4.7" />
                                    </svg>
                                </div>
                                <div class="about-stat-meta">
                                    <div class="about-stat-value">NABH</div>
                                    <div class="about-stat-label">Accredited Centre</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="about-stat-item">
                                <div class="about-stat-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m11 3 4 2-4 8-4-2 4-8Zm-3.5 9-1 2 2 1 1-2" />
                                        <path d="M14 7a6 6 0 0 1 1 12H7m-3 2h16M5 16h7" />
                                    </svg>
                                </div>
                                <div class="about-stat-meta">
                                    <div class="about-stat-value">NABL</div>
                                    <div class="about-stat-label">Accredited Laboratory</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="about-stat-item">
                                <div class="about-stat-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="8" r="5" />
                                        <path d="m8.5 11.6-2 9.4 5.5-3 5.5 3-2-9.4" />
                                        <path d="m10.5 8 1 1 2-2" />
                                    </svg>
                                </div>
                                <div class="about-stat-meta">
                                    <div class="about-stat-value">QCI</div>
                                    <div class="about-stat-label">Recommended Centre</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="about-stat-item">
                                <div class="about-stat-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 2 4.5 5v6c0 5 3 8.5 7.5 11 4.5-2.5 7.5-6 7.5-11V5L12 2Z" />
                                        <path d="m8.5 12 2.3 2.3 4.7-4.7" />
                                    </svg>
                                </div>
                                <div class="about-stat-meta">
                                    <div class="about-stat-value">ANSI</div>
                                    <div class="about-stat-label">Standards Alignment</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Friends 3-Column Split Feature Section -->
    <section class="section-pad pt-0">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="d-flex flex-column justify-content-center h-100 pe-lg-3">
                        <span class="friends-eyebrow"><i class="bi bi-shield-check"></i> Our Commitment</span>
                        <h2 class="section-title">Dedicated to Accurate Diagnostics, Every Day</h2>
                        <p class="mb-4">
                            Located in Shakurpur Village, New Delhi, Friends X-Ray Centre supports patients and
                            referring physicians with clear imaging, clean facilities, and dependable coordination.
                        </p>
                        <div>
                            <a href="contact.php" class="btn-fx btn-fx-teal">Book Appointment</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
                    <div class="vision-photo-card">
                        <img src="assets/images/about/why-choose-us.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Diagnostic consultation at Friends X-Ray Centre">
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
                    <div class="vision-side-card">
                        <div>
                            <div class="service-icon-box border-0" style="background-color: #091e36;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 512 512"
                                    fill="none" stroke="#FFFFFF" stroke-width="20" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M66 212 C38 72 223 26 258 175 C293 26 478 72 450 212" />
                                    <path d="M26 249 H128 L184 175 L258 323 L313 249 H481" />
                                    <path d="M119 287 L258 425 L398 287" />
                                    <g fill="#FFFFFF" stroke="none">
                                        <circle cx="26" cy="249" r="13" />
                                        <circle cx="184" cy="175" r="13" />
                                        <circle cx="258" cy="323" r="13" />
                                        <circle cx="313" cy="249" r="13" />
                                        <circle cx="481" cy="249" r="13" />
                                    </g>
                                </svg>
                            </div>
                            <h3 class="h4 mb-3">Patient-First Diagnostic Care</h3>
                            <p>
                                From scheduling your visit to collecting your reports, our team ensures every step is
                                calm, clear, and well-assisted.
                            </p>
                        </div>
                        <a href="services.php" class="service-read-more text-white">
                            Explore Services <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Our Diagnostic Services (Friends 3-Column Grid with Featured Teal Card) -->
    <section id="services" class="section-pad bg-light-fx">
        <div class="container">
            <div class="row align-items-center mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="friends-eyebrow">
                        <i class="bi bi-activity"></i>
                        Our Diagnostic Services
                    </span>
                    <h2 class="section-title mb-0">
                        Comprehensive Diagnostic &amp; Imaging Services
                    </h2>
                </div>
                <div class="col-lg-5 text-end" data-aos="fade-up">
                    <!-- <p class="mb-3">
                        Access diagnostic services designed to support accurate
                        medical evaluation and informed healthcare decisions.
                    </p> -->
                    <a href="services.php" class="btn-fx btn-fx-teal">
                        All Services
                    </a>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up">
                <?php foreach (array_slice($services, 0, 6) as $service): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card <?= $service['featured'] ? 'is-featured' : ''; ?>">
                            <div class="service-icon-box">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <?= $service['icon']; ?>
                                </svg>
                            </div>
                            <!-- <span class="service-tag">
                                Diagnostic Service
                            </span> -->
                            <h3><?= htmlspecialchars($service['title']); ?></h3>
                            <p><?= htmlspecialchars($service['description']); ?></p>
                            <a href="service-details.php?service=<?= urlencode($service['slug']); ?>"
                                class="service-read-more">
                                Read More
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 6. Why Choose Us (Asymmetric Bento Grid + Minimalist Accordion) -->
    <section id="why-choose-us" class="section-pad">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="row g-3 align-items-stretch">
                        <!-- Tall Left Photo with Play/Explore Button -->
                        <div class="col-sm-6">
                            <div class="why-tall-photo">
                                <img src="assets/images/about/mri.jpg"
                                    onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                    alt="Diagnostic specialist guiding patient at Friends X-Ray Centre">
                            </div>
                        </div>

                        <!-- Right Stacked Card + Photo -->
                        <div class="col-sm-6 d-flex flex-column gap-3">
                            <div class="why-cta-card">
                                <h3>Take Charge of Your Health Today</h3>
                                <p>
                                    Reach out to Friends X-Ray Centre for dependable diagnostic guidance and appointment
                                    scheduling.
                                </p>
                                <a href="tel:+919810533520" class="why-phone-link">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span>+91 98105 33520</span>
                                </a>
                            </div>

                            <div class="why-bottom-photo flex-grow-1">
                                <img src="assets/images/about/ecg.jpg"
                                    onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                    alt="Modern diagnostic laboratory at Friends X-Ray Centre">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <span class="friends-eyebrow d-inline-flex align-items-center gap-2">
                        <i class="bi bi-heart-fill"></i>
                        <span>Why Choose Us</span>
                    </span>
                    <h2 class="section-title">Friends, Your health is our highest priority.</h2>
                    <p class="mb-4">
                        We combine quality-focused diagnostic workflows with compassionate, patient-centred care. Every
                        visit is guided by clarity, comfort, and dependable support to help you make informed healthcare
                        decisions.
                    </p>

                    <div class="accordion friends-accordion" id="whyAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#whyOne" aria-expanded="false">
                                    Quality Standards
                                </button>
                            </h3>
                            <div id="whyOne" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                                <div class="accordion-body">
                                    Disciplined diagnostic and laboratory workflows aligned with NABH, NABL, and QCI
                                    quality frameworks.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#whyTwo" aria-expanded="false">
                                    Advanced Diagnostic Facilities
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
                                    data-bs-target="#whyThree" aria-expanded="false">
                                    Patient-Centred Care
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
                                    data-bs-target="#whyFour" aria-expanded="false">
                                    Professional Diagnostic Support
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

    <!-- 7. How It Works (Friends Staggered 4-Step Process) -->
    <section id="how-it-works" class="section-pad bg-light-fx">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 800px;" data-aos="fade-up">
                <span class="friends-eyebrow"><i class="bi bi-diagram-3-fill"></i> How It Works</span>
                <h2 class="section-title">Your Diagnostic Journey Made Simple</h2>
                <p class="section-subtitle mx-auto">
                    Four clear steps from scheduling your appointment to receiving your diagnostic reports.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="friends-step-col">
                        <div class="friends-step-badge">01</div>
                        <div class="friends-step-card">
                            <h4>Book Your Appointment</h4>
                            <p>Call +91 98105 33520 or send an enquiry online to confirm your slot.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="friends-step-col">
                        <div class="friends-step-card">
                            <h4>Visit Our Diagnostic Centre</h4>
                            <p>Arrive at Yadav Market, Shakurpur Village with your prescription.</p>
                        </div>
                        <div class="friends-step-badge">02</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="friends-step-col">
                        <div class="friends-step-badge">03</div>
                        <div class="friends-step-card">
                            <h4>Complete Your Diagnostic Test</h4>
                            <p>Our trained team guides you comfortably through your scheduled test.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="friends-step-col">
                        <div class="friends-step-card">
                            <h4>Receive Your Reports</h4>
                            <p>Collect your diagnostic reports at our centre or enquire for digital delivery.</p>
                        </div>
                        <div class="friends-step-badge">04</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Patient Testimonials (Friends Bento Grid) -->
    <section id="testimonials" class="section-pad">
        <div class="container">
            <div class="row align-items-end mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">0l
                    <span class="friends-eyebrow"><i class="bi bi-chat-quote-fill"></i> Patient Stories</span>
                    <h2 class="section-title mb-0">What Our Patients Say</h2>
                </div>
                <div class="col-lg-5 text-lg-end" data-aos="fade-up">
                    <a href="https://www.google.com/maps/search/?api=1&query=Friends+X-Ray+Centre+Shakurpur+New+Delhi+110034"
                        target="_blank" rel="noopener noreferrer" class="btn-fx btn-fx-teal">
                        Google Reviews
                    </a>
                </div>
            </div>

            <div class="row g-4 align-items-stretch" data-aos="fade-up">
                <?php
                $renderStars = static function (float $rating): string {
                    $html = '';
                    for ($i = 1; $i <= 5; $i++) {
                        if ($rating >= $i) {
                            $html .= '<i class="bi bi-star-fill"></i>';
                        } elseif ($rating >= ($i - 0.5)) {
                            $html .= '<i class="bi bi-star-half"></i>';
                        } else {
                            $html .= '<i class="bi bi-star"></i>';
                        }
                    }
                    return $html;
                };
                ?>

                <!-- Left Column: Continuous Upward Vertical Slider -->
                <div class="col-lg-4">
                    <div class="testimonial-marquee-window">
                        <div class="testimonial-track track-up">
                            <?php for ($pass = 0; $pass < 2; $pass++): ?>
                                <?php foreach ($testimonials['left'] as $item): ?>
                                    <div class="testimonial-card" <?= $pass === 1 ? ' aria-hidden="true"' : ''; ?>>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="star-row">
                                                <?= $renderStars((float) $item['rating']); ?>
                                            </div>
                                            <i class="bi bi-quote testimonial-quote-icon"></i>
                                        </div>
                                        <p class="small fst-italic mb-3">“<?= htmlspecialchars($item['quote']); ?>”</p>
                                        <div class="testimonial-author">
                                            <img src="<?= htmlspecialchars($item['avatar']); ?>"
                                                alt="<?= $pass === 1 ? '' : htmlspecialchars($item['author']); ?>"
                                                class="testimonial-avatar">
                                            <div>
                                                <strong
                                                    class="d-block author-name"><?= htmlspecialchars($item['author']); ?></strong>
                                                <span class="text-muted"
                                                    style="font-size: 0.76rem;"><?= htmlspecialchars($item['subtitle']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <!-- Center Column: Highlight Rating Card -->
                <div class="col-lg-4">
                    <div class="testimonial-center-card">
                        <img src="assets/images/about/testimonial-center.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Friends X-Ray Centre Patient Care">
                        <div>
                            <div class="star-row fs-5 mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-half"></i>
                            </div>
                            <div class="d-flex justify-content-center align-items-baseline gap-2 mb-1">
                                <span class="h2 fw-bold mb-0 text-dark"><span data-counter="4.5"
                                        data-decimals="1">4.5</span> ★</span>
                                <span class="h4 fw-bold mb-0" style="color: var(--fx-teal);"><span data-counter="152"
                                        data-decimals="0">152</span> Reviews</span>
                            </div>
                            <p class="small text-muted mb-0">Client-provided Google rating reference (subject to
                                verification)</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Continuous Downward Vertical Slider -->
                <div class="col-lg-4">
                    <div class="testimonial-marquee-window">
                        <div class="testimonial-track track-down">
                            <?php for ($pass = 0; $pass < 2; $pass++): ?>
                                <?php foreach ($testimonials['right'] as $item): ?>
                                    <div class="testimonial-card" <?= $pass === 1 ? ' aria-hidden="true"' : ''; ?>>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="star-row">
                                                <?= $renderStars((float) $item['rating']); ?>
                                            </div>
                                            <i class="bi bi-quote testimonial-quote-icon"></i>
                                        </div>
                                        <p class="small fst-italic mb-3">“<?= htmlspecialchars($item['quote']); ?>”</p>
                                        <div class="testimonial-author">
                                            <img src="<?= htmlspecialchars($item['avatar']); ?>"
                                                alt="<?= $pass === 1 ? '' : htmlspecialchars($item['author']); ?>"
                                                class="testimonial-avatar">
                                            <div>
                                                <strong
                                                    class="d-block author-name"><?= htmlspecialchars($item['author']); ?></strong>
                                                <span class="text-muted"
                                                    style="font-size: 0.76rem;"><?= htmlspecialchars($item['subtitle']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Friends Rounded Dark CTA Banner -->
    <section class="section-pad py-0">
        <div class="container">
            <div class="friends-cta-box"
                style="background-image: url('assets/images/about/cta-bg.jpg'), url('assets/images/placeholder-medical.svg');"
                data-aos="fade-up">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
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
                            <a href="contact.php" class="btn-fx btn-fx-white">
                                Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. Friends 3-Card Blog & Health Insights -->
    <section id="blog" class="section-pad">
        <div class="container">
            <div class="row align-items-end mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="friends-eyebrow"><i class="bi bi-journal-medical"></i> Health Insights</span>
                    <h2 class="section-title mb-0">Latest Diagnostic &amp; Health Articles</h2>
                </div>
                <div class="col-lg-5 text-lg-end" data-aos="fade-up">
                    <a href="services.html" class="btn-fx btn-fx-teal">Explore Services</a>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up">
                <?php foreach ($blogs as $post): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="friends-gallery-card friends-blog-card">
                            <a href="<?= htmlspecialchars($post['link']); ?>" class="friends-gallery-thumb">
                                <img src="<?= htmlspecialchars($post['image']); ?>"
                                    onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                                    alt="<?= htmlspecialchars($post['title']); ?>">
                                <span class="friends-gallery-tag"><?= htmlspecialchars($post['category']); ?></span>
                            </a>
                            <div class="friends-gallery-body">
                                <div class="blog-meta-row">
                                    <span><i class="bi bi-calendar3"></i> <?= htmlspecialchars($post['date']); ?></span>
                                    <span><i class="bi bi-clock"></i> <?= htmlspecialchars($post['read_time']); ?></span>
                                </div>
                                <h4>
                                    <a href="<?= htmlspecialchars($post['link']); ?>"
                                        class="text-decoration-none text-reset">
                                        <?= htmlspecialchars($post['title']); ?>
                                    </a>
                                </h4>
                                <p><?= htmlspecialchars($post['excerpt']); ?></p>
                                <a href="<?= htmlspecialchars($post['link']); ?>" class="service-read-more">
                                    Read Article <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php
$content = ob_get_clean();
require 'layout.php';
?>