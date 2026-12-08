<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'ecg';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>ECG &amp; Cardiac Screening</h1>
      <p class="page-hero-subtitle">
        Quick, comfortable electrocardiogram testing to support heart rhythm and preventive cardiac evaluation in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">ECG</li>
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
              <i class="bi bi-activity"></i> ECG
            </span>

            <h2 class="section-title h2 mb-3">ECG Overview</h2>
            <p>
              An Electrocardiogram (ECG) records the electrical signals of the heart quickly and painlessly. These recordings help your doctor assess heart rate and rhythm and decide whether further evaluation is needed.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you confirm your ECG test request, explain what to expect during the brief recording, and guide you on report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">ECG Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Resting 12-Lead ECG</h4>
                <p>
                  A standard resting ECG captures your heart’s electrical rhythm while you lie comfortably still for a few minutes.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Pre-Procedure &amp; Routine Checks</h4>
                <p>
                  Often requested by physicians before minor procedures or as part of a routine general health evaluation.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Symptom-Guided ECG</h4>
                <p>
                  Your doctor may advise an ECG to review symptoms such as palpitations, dizziness, or blood pressure follow-ups.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Follow-Up Rhythm Comparison</h4>
                <p>
                  Earlier ECG tracings can be helpful for your physician when comparing cardiac rhythm changes over time.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your ECG</h4>
                <p>
                  No fasting is typically required. Avoid applying oily creams or lotions on the chest before your visit, and bring your doctor’s referral along with any prior ECG reports.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How ECG Testing Helps</h3>
            <p class="mb-4">
              Your doctor reviews ECG tracings alongside your symptoms, medical history, and physical examination. Having a clear baseline ECG supports timely clinical decisions and follow-up comparison.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for a resting ECG as part of a medical evaluation</li>
                    <li>People advised a pre-operative or routine cardiac rhythm check</li>
                    <li>Patients managing blood pressure or follow-up heart reviews</li>
                    <li>Patients returning for follow-up tracings to compare with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Confirm your ECG referral and scheduling availability</li>
                    <li>Explain what to wear and avoid before your ECG recording</li>
                    <li>Ensure a calm, comfortable, and private testing environment</li>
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
                  <h2>Book Your ECG Appointment</h2>
                  <p class="mb-4">
                    Please confirm ECG availability and scheduling with our centre prior to visiting.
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
