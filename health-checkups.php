<?php
ob_start();
require_once __DIR__ . '/includes/data.php';
$currentSlug = 'health-checkups';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>Preventive Health Checkups</h1>
      <p class="page-hero-subtitle">
        Structured preventive screening packages tailored for routine wellness monitoring in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Health Checkups</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<main>
  <section class="section-pad">
    <div class="container">
      <div class="row g-5">
        <!-- Left Main Content -->
        <div class="col-lg-8" data-aos="fade-up">
          <div class="service-detail-content">
            <span class="friends-eyebrow">
              <i class="bi bi-activity"></i> Health Checkups
            </span>

            <h2 class="section-title h2 mb-3">Health Checkups Overview</h2>
            <p>
              Preventive health checkups combine routine laboratory and diagnostic assessments to help you monitor your general well-being proactively. These evaluations give your doctor a clear overview of key health indicators.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you review available checkup options, confirm test inclusions and pricing, and guide you on preparation and report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">Health Checkup Options &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Basic Health Checkup</h4>
                <p>
                  Foundational preventive screening designed for routine wellness monitoring. Exact test inclusions and pricing are confirmed upon enquiry.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Comprehensive Health Checkup</h4>
                <p>
                  A broader preventive evaluation for individuals seeking a more detailed routine health assessment with coordinated scheduling.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Full Body Health Checkup</h4>
                <p>
                  An extensive preventive checkup option that can be discussed with our diagnostic team based on your physician’s advice.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Coordinated Visit Scheduling</h4>
                <p>
                  Our front desk helps coordinate blood sample collection and any imaging steps during your visit to keep your checkup smooth.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your Health Checkup</h4>
                <p>
                  Many preventive packages include fasting blood tests requiring 8–12 hours of overnight fasting. Confirm fasting guidelines, test inclusions, and current pricing with our team before your visit.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How Preventive Checkups Help</h3>
            <p class="mb-4">
              Your doctor reviews checkup results alongside your lifestyle, symptoms, and medical history. Periodic baseline assessments make it easier to notice gradual health changes early and compare trends over time.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Adults seeking routine annual preventive wellness screening</li>
                    <li>Families planning coordinated diagnostic checkups</li>
                    <li>Individuals monitoring metabolic or lifestyle health markers</li>
                    <li>Patients advised a baseline health checkup by their doctor</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Share exact test inclusions and current pricing on enquiry</li>
                    <li>Explain overnight fasting and pre-visit preparation clearly</li>
                    <li>Coordinate sample collection and imaging steps smoothly</li>
                    <li>Let you know when your reports are ready and how to collect them</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="friends-cta-box section-pad mt-4"
              style="background-image: url('assets/images/about/cta-bg.jpg'), url('assets/images/placeholder-medical.svg');"
              data-aos="fade-up">
              <div class="row align-items-center g-4">
                <div class="col-lg-10">
                  <h2>Book Your Health Checkup</h2>
                  <p class="mb-4">
                    Enquire with our centre for current package pricing, test inclusions, and appointment scheduling.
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
        </div>

        <!-- Right Sticky Sidebar -->
        <aside class="col-lg-4">
          <?php include 'includes/services-sidebar.php'; ?>
        </aside>
      </div>
    </div>
  </section>
</main>

<?php
$content = ob_get_clean();
require 'layout.php';
?>
