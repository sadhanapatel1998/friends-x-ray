<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'digital-imaging';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>Digital Imaging Solutions</h1>
      <p class="page-hero-subtitle">
        Streamlined digital diagnostic capture supporting clear visualization and convenient clinical review in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Digital Imaging</li>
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
              <i class="bi bi-activity"></i> Digital Imaging
            </span>
            <h2 class="section-title h2 mb-3">Digital Imaging Overview</h2>
            <p>
              Digital imaging captures diagnostic views electronically rather than relying solely on conventional film workflows. Clear, high-contrast digital images help your doctor review findings accurately and decide whether further evaluation is needed.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you confirm the imaging requested by your doctor, explain what to expect during your visit, and guide you on report collection.
            </p>
            <h3 class="h4 mt-4 mb-3">Digital Imaging Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. High-Clarity Digital Capture</h4>
                <p>
                  Electronic image processing produces crisp, clear diagnostic views tailored to the anatomical area listed on your referral.
                </p>
              </div>
              <div class="service-offer-item">
                <h4>2. Immediate Positioning Review</h4>
                <p>
                  Digital previewing helps verify proper alignment during your visit, reducing the need for repeat appointments.
                </p>
              </div>
              <div class="service-offer-item">
                <h4>3. Clinician-Friendly Formats</h4>
                <p>
                  Clear imaging outputs make it straightforward for your treating doctor or specialist to inspect details during consultation.
                </p>
              </div>
              <div class="service-offer-item">
                <h4>4. Organized Follow-Up Comparison</h4>
                <p>
                  Consistent digital records support side-by-side comparison when your physician tracks recovery or earlier findings.
                </p>
              </div>
              <div class="service-offer-item">
                <h4>5. Preparing for Digital Imaging</h4>
                <p>
                  Bring your doctor’s referral along with any earlier imaging films or reports for the same concern so your visit is smooth and well-coordinated.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How Digital Imaging Helps</h3>
            <p class="mb-4">
              Your doctor reviews digital images alongside your symptoms, medical history, and physical examination. Clear visualization and organized records help save time during specialist consultations.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for clear digital diagnostic imaging</li>
                    <li>People consulting specialists who require crisp image detail</li>
                    <li>Patients needing organized diagnostic records for follow-up</li>
                    <li>Patients returning to compare new scans with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Check the requested imaging study listed on your referral</li>
                    <li>Explain what to bring and confirm any preparation before your visit</li>
                    <li>Guide you comfortably through the imaging process</li>
                    <li>Let you know when your report is expected and how to collect it</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="friends-cta-box section-pad mt-4"
              style="background-image: url('assets/images/about/cta-bg.jpg'), url('assets/images/placeholder-medical.svg');"
              data-aos="fade-up">
              <div class="row align-items-center g-4">
                <div class="col-lg-10">
                  <h2>Book Your Digital Imaging Appointment</h2>
                  <p class="mb-4">
                    Please confirm specific digital imaging availability with our centre prior to visiting.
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
