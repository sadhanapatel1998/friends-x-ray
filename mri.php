<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'mri';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>MRI Diagnostics</h1>
      <p class="page-hero-subtitle">
        Magnetic resonance imaging for detailed neurological, joint, and soft-tissue diagnostic review in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">MRI</li>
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
              <i class="bi bi-activity"></i> MRI
            </span>

            <h2 class="section-title h2 mb-3">MRI Overview</h2>
            <p>
              Magnetic Resonance Imaging (MRI) uses magnetic fields and radio waves to capture detailed images of soft tissues, joints, spine, and neurological structures without ionizing radiation. These images help your doctor evaluate the area of concern thoroughly.
            </p>
            <p>
              At Friends X-Ray Centre – Diagnostics &amp; Imaging in Shakurpur, New Delhi, our team can help you confirm the MRI study requested by your doctor, complete safety screening, and guide you on report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">MRI Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Brain &amp; Neurological MRI</h4>
                <p>
                  Provides your doctor with detailed soft-tissue views of the brain and surrounding structures as advised in your clinical referral.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Spine &amp; Disc MRI</h4>
                <p>
                  Targeted MRI views help your doctor assess cervical, thoracic, or lumbar spine structures, discs, and nerve spaces.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Joint &amp; Musculoskeletal MRI</h4>
                <p>
                  Helps evaluate ligaments, tendons, cartilage, and joint structures for knee, shoulder, wrist, or other areas specified on your referral.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Abdominal &amp; Pelvic MRI</h4>
                <p>
                  Your doctor may request a targeted soft-tissue MRI to evaluate a specific clinical concern. Share the study name written on your referral when enquiring.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your MRI</h4>
                <p>
                  All metallic objects, watches, and jewellery must be removed before entering the scan area. Inform our team about any pacemakers, implants, stents, or metal devices when enquiring, and bring your referral and prior reports.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How MRI Imaging Helps</h3>
            <p class="mb-4">
              Your doctor reviews MRI findings alongside your symptoms, medical history, and physical examination. High soft-tissue contrast helps clinicians plan targeted treatment or compare changes across follow-up visits.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for brain, spine, or nerve evaluation</li>
                    <li>People advised to get joint, ligament, or sports-injury imaging</li>
                    <li>Patients requiring non-ionizing soft-tissue visualization</li>
                    <li>Patients returning for follow-up imaging to compare with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Check the requested MRI study and coil area listed on your referral</li>
                    <li>Complete pre-scan metal and implant safety screening beforehand</li>
                    <li>Guide you calmly through positioning and scan expectations</li>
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
                  <h2>Book Your MRI Appointment</h2>
                  <p class="mb-4">
                    Please confirm MRI availability and safety screening requirements with our centre prior to visiting.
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
