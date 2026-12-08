<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'ct-scan';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>CT Scan Services</h1>
      <p class="page-hero-subtitle">
        Cross-sectional computed tomography imaging to assist clinicians with detailed internal visualization in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">CT Scan</li>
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
              <i class="bi bi-activity"></i> CT Scan
            </span>

            <h2 class="section-title h2 mb-3">CT Scan Overview</h2>
            <p>
              A CT (Computed Tomography) scan combines multiple X-ray views to produce detailed cross-sectional images of bones, blood vessels, and internal organs. These images help your doctor assess the area of concern and decide on appropriate care.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you confirm the scan requested on your referral, explain any contrast or fasting instructions, and guide you on report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">CT Scan Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Head &amp; Sinus CT</h4>
                <p>
                  Cross-sectional imaging gives your doctor a detailed view of cranial and sinus structures as advised in your clinical referral.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Chest &amp; Thoracic CT</h4>
                <p>
                  Targeted thoracic CT views help your doctor evaluate lung fields and chest structures when more detail than a plain radiograph is needed.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Abdomen &amp; Pelvis CT</h4>
                <p>
                  Detailed cross-sectional imaging of abdominal and pelvic organs performed according to the specific protocol written on your referral.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Bone &amp; Spine CT</h4>
                <p>
                  Your doctor may request a skeletal or spine CT to examine complex fractures or joint alignment in detail.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your CT Scan</h4>
                <p>
                  Bring your doctor’s referral, previous imaging reports, and recent kidney function test results if a contrast scan is advised. Inform our team about any allergies or medical conditions when enquiring.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How CT Imaging Helps</h3>
            <p class="mb-4">
              Your doctor reviews CT findings alongside your symptoms, medical history, and physical examination. Cross-sectional detail helps clarify complex clinical questions and supports follow-up comparison over time.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for head, chest, or abdominal CT evaluation</li>
                    <li>People advised to get detailed bone or spine cross-sectional views</li>
                    <li>Patients requiring specialist-directed diagnostic clarification</li>
                    <li>Patients returning for follow-up imaging to compare with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Check the requested CT study and contrast details on your referral</li>
                    <li>Explain what to bring and confirm fasting or lab prerequisites</li>
                    <li>Guide you comfortably through positioning during the scan</li>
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
                  <h2>Book Your CT Scan Appointment</h2>
                  <p class="mb-4">
                    Please confirm CT scan availability and contrast preparation requirements with our centre prior to visiting.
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
