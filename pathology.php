<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'pathology';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>Clinical Pathology Laboratory</h1>
      <p class="page-hero-subtitle">
        Laboratory sample analysis and routine blood investigations guided by quality laboratory standards in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Pathology</li>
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
              <i class="bi bi-activity"></i> Pathology
            </span>

            <h2 class="section-title h2 mb-3">Pathology Overview</h2>
            <p>
              Clinical pathology testing examines blood, urine, and other clinical samples to support routine wellness monitoring and physician-guided diagnosis. These results help your doctor assess your health and decide whether further evaluation is needed.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you confirm the tests listed on your prescription, explain any fasting guidelines, and guide you on report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">Pathology Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Routine Blood Investigations</h4>
                <p>
                  Includes foundational checks such as complete blood count (CBC) and blood glucose testing as advised by your doctor.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Organ &amp; Metabolic Profiles</h4>
                <p>
                  Targeted blood panels help your doctor review liver, kidney, lipid, and thyroid parameters based on your prescription.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Urine &amp; Clinical Microscopy</h4>
                <p>
                  Standard sample testing requested by your clinician to evaluate routine urinary or infection-related markers.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Preventive Screening Panels</h4>
                <p>
                  Coordinated laboratory testing performed alongside preventive health checkup enquiries.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your Pathology Test</h4>
                <p>
                  Some blood investigations require 8–12 hours of overnight fasting (water is usually permitted). Bring your doctor’s prescription and confirm fasting instructions with our desk before your visit.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How Pathology Testing Helps</h3>
            <p class="mb-4">
              Your doctor reviews laboratory values alongside your symptoms, medical history, and physical examination. Comparing repeat test results over time helps track wellness trends and treatment progress.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for routine blood or urine investigations</li>
                    <li>People monitoring blood sugar, thyroid, or cholesterol levels</li>
                    <li>Individuals undergoing preventive wellness evaluations</li>
                    <li>Patients returning for follow-up lab tests to compare with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Check the requested laboratory tests listed on your prescription</li>
                    <li>Explain fasting windows and sample collection guidance beforehand</li>
                    <li>Ensure hygienic, comfortable sample collection at the centre</li>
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
                  <h2>Book Your Pathology Test</h2>
                  <p class="mb-4">
                    Please confirm specific test availability and fasting instructions with our centre prior to visiting.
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
