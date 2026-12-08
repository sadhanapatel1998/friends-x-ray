<?php
ob_start();
require_once __DIR__ . '/includes/data.php';

$currentSlug = 'x-ray';
$relatedServices = array_values(array_filter($services, static function (array $svc) use ($currentSlug): bool {
  return ($svc['slug'] ?? '') !== $currentSlug;
}));
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>Digital X-Ray Imaging</h1>
      <p class="page-hero-subtitle">
        High-clarity radiographic imaging designed to support accurate skeletal, chest, and routine diagnostic
        evaluation in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="services.php">Services</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">X-Ray</li>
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
              <i class="bi bi-activity"></i> Digital X-Ray
            </span>

            <h2 class="section-title h2 mb-3">Digital X-Ray Overview</h2>
            <p>
              A digital X-ray captures images of a specific part of the body, such as
              the chest, bones, or joints. These images help your doctor assess the area
              of concern and decide whether further evaluation is needed.
            </p>
            <p>
              At Friends X-Ray Center Diagnostic &amp; Imaging in Shakurpur, New Delhi,
              our team can help you confirm the views requested by your doctor, explain
              what to expect during the examination, and guide you on report collection.
            </p>

            <h3 class="h4 mt-4 mb-3">X-Ray Services &amp; Patient Guidance</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Chest X-Ray</h4>
                <p>
                  A chest X-ray gives your doctor a view of the lungs, ribs, and
                  surrounding chest structures. It may be requested as part of an
                  initial assessment or to compare with earlier chest images.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>2. Bone &amp; Joint X-Ray</h4>
                <p>
                  Targeted X-rays help your doctor assess suspected fractures,
                  joint alignment, and changes following an injury. The area and views
                  are selected based on your referral, whether it’s for a wrist,
                  shoulder, knee, or another joint.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>3. Spine &amp; Neck X-Ray</h4>
                <p>
                  These images help your doctor examine bone structure and alignment
                  in the requested part of the spine. Your referral may specify the
                  neck, upper back, or lower back, along with the views needed.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>4. Abdominal &amp; Pelvic X-Ray</h4>
                <p>
                  Your doctor may request an abdominal or pelvic X-ray to help evaluate
                  a specific concern. When enquiring, share the examination name
                  written on your referral so our team can confirm availability and
                  let you know about any preparation.
                </p>
              </div>

              <div class="service-offer-item">
                <h4>5. Preparing for Your X-Ray</h4>
                <p>
                  Bring your doctor’s referral and any previous images or reports for
                  the same concern. If you have difficulty standing or moving into
                  certain positions, let our team know when you enquire so they can
                  explain how the examination is usually carried out.
                </p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">How X-Ray Imaging Helps</h3>
            <p class="mb-4">
              Your doctor reviews X-ray findings alongside your symptoms, medical
              history, and physical examination. For follow-up visits, earlier images
              may help your doctor compare changes over time. This can be useful when
              checking how a bone injury is healing or reviewing a previously noted
              finding.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for a chest X-ray as part of a medical evaluation</li>
                    <li>People advised to get imaging after a fall or suspected bone injury</li>
                    <li>Patients referred for specific views of the spine, neck, or joints</li>
                    <li>Patients returning for follow-up imaging to compare with earlier results</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">How Our Team Can Help</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Check the requested examination and views listed on your referral</li>
                    <li>Explain what to bring and confirm any preparation before your visit</li>
                    <li>Guide you through the positions needed for each requested view</li>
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
                  <h2>Book Your X-Ray Appointment</h2>
                  <p class="mb-4">
                    Please confirm specific X-Ray view availability with our centre prior to visiting.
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

        <!-- Right Sticky Sidebar: Rest of Services (Title + SVG Icon Only) -->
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