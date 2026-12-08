<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'ultrasound';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>Ultrasound &amp; Sonography</h1>
      <p class="page-hero-subtitle">
        Non-invasive sound-wave imaging for abdominal, pelvic, and soft-tissue diagnostic evaluation in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Ultrasound</li>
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
              <i class="bi bi-activity"></i> Ultrasound
            </span>

            <h2 class="section-title h2 mb-3">Ultrasound Overview</h2>
            <p>
              An ultrasound scan uses sound waves to capture live images of internal organs and soft-tissue structures without ionizing radiation. These images help your doctor assess the area of concern and decide whether further evaluation is needed.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you confirm the scan requested by your doctor, explain any preparation required, and guide you on report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">Ultrasound Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Abdominal Ultrasound</h4>
                <p>
                  An abdominal ultrasound gives your doctor a view of organs such as the liver, gallbladder, kidneys, pancreas, and spleen. It may be requested as part of an initial evaluation or to compare with earlier scans.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Pelvic &amp; KUB Sonography</h4>
                <p>
                  Targeted sonography helps your doctor examine the kidneys, ureters, urinary bladder, and pelvic structures. The area and protocol are selected based on your referral.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Small Parts &amp; Soft-Tissue Scans</h4>
                <p>
                  High-resolution ultrasound helps your doctor evaluate superficial structures as specified in your referral. Share the scan name written on your prescription when enquiring.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Follow-Up Ultrasound Scans</h4>
                <p>
                  Your doctor may request a repeat ultrasound to review an earlier finding over time. When enquiring, share your referral details so our team can confirm availability and scheduling.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your Ultrasound</h4>
                <p>
                  Preparation depends on the scan requested—some abdominal scans require fasting, while pelvic or KUB scans may require a full bladder. Bring your doctor’s referral and any previous reports for comparison.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How Ultrasound Imaging Helps</h3>
            <p class="mb-4">
              Your doctor reviews ultrasound findings alongside your symptoms, medical history, and physical examination. For follow-up visits, earlier scans may help your doctor compare changes over time and guide your ongoing care.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for an abdominal or pelvic ultrasound evaluation</li>
                    <li>People advised to get kidney, bladder, or soft-tissue sonography</li>
                    <li>Patients requiring radiation-free diagnostic imaging</li>
                    <li>Patients returning for follow-up scans to compare with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Check the requested ultrasound scan listed on your referral</li>
                    <li>Explain fasting or full-bladder preparation before your visit</li>
                    <li>Guide you comfortably through the scan procedure</li>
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
                  <h2>Book Your Ultrasound Appointment</h2>
                  <p class="mb-4">
                    Please confirm specific ultrasound scan availability and preparation instructions with our centre prior to visiting.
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
