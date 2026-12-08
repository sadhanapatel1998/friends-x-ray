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
            <span class="friends-eyebrow"><i class="bi bi-activity"></i> Proposed Diagnostic Category</span>
            <h2 class="section-title h2 mb-3">Overview</h2>
            <p>
              Digital X-Ray imaging is a foundational diagnostic tool used to capture clear internal views of bones,
              chest structures, and soft-tissue regions. At Friends X-Ray Centre – Diagnostics &amp; Imaging, our focus
              is on delivering dependable radiographic support with patient comfort and clear communication.
            </p>

            <h3 class="h4 mt-4 mb-3">What We Offer</h3>
            <div class="service-offer-list">
              <div class="service-offer-item">
                <h4>1. Chest &amp; Respiratory Radiographs</h4>
                <p>Supports physicians in evaluating lung fields, airways, and thoracic structures as advised
                  clinically.</p>
              </div>
              <div class="service-offer-item">
                <h4>2. Bone &amp; Joint Imaging</h4>
                <p>Clear views for assessing fractures, joint alignment, and musculoskeletal concerns across
                  extremities.</p>
              </div>
              <div class="service-offer-item">
                <h4>3. Spine &amp; Cervical Views</h4>
                <p>Targeted radiographic angles to assist in evaluating spinal posture, alignment, and back discomfort.
                </p>
              </div>
              <div class="service-offer-item">
                <h4>4. Abdominal &amp; Pelvic X-Ray</h4>
                <p>Routine plain radiographic views performed according to your referring doctor’s prescription.</p>
              </div>
              <div class="service-offer-item">
                <h4>5. Preparation &amp; Patient Guidance</h4>
                <p>Wear comfortable clothing without metal zippers or jewellery over the examination area, and inform
                  staff if you may be pregnant.</p>
              </div>
            </div>

            <hr class="my-4 opacity-25">

            <h3 class="h4 mb-3">Why It Matters</h3>
            <p class="mb-4">
              Timely and clear radiographic imaging helps clinicians make informed healthcare decisions. Every visit at
              Friends X-Ray Centre is guided by hygiene, attentive staff, and straightforward support from check-in to
              report collection.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-info-box tint-neutral h-100">
                  <h4 class="h5 mb-3">Who This Service Is For</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Patients referred for chest or skeletal evaluation</li>
                    <li>Individuals with suspected fractures or joint pain</li>
                    <li>Routine pre-employment or physician-advised checks</li>
                    <li>Anyone requiring clear radiographic comparison</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="service-info-box tint-mint h-100">
                  <h4 class="h5 mb-3">Benefits of Choosing Friends</h4>
                  <ul class="service-bullet-list mb-0">
                    <li>Quality-focused diagnostic &amp; hygiene workflows</li>
                    <li>Courteous staff and calm examination rooms</li>
                    <li>Clear pre-test instructions before your visit</li>
                    <li>Direct front-desk help at +91 98105 33520</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="friends-cta-box section-pad mt-4"
              style="background-image: url('assets/images/about/cta-bg.jpg'), url('assets/images/placeholder-medical.svg');"
              data-aos="fade-up">
              <div class="row align-items-center g-4">
                <div class="col-lg-10">
                  <h2>Confirm Availability &amp; Timing</h2>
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
          <div class="related-services-sidebar">
            <h3 class="related-services-title">Related Services</h3>
            <div class="related-services-list">
              <?php foreach ($relatedServices as $idx => $svc):
                $svcSlug = $svc['slug'] ?? '';
                $svcHref = $svcSlug === 'x-ray' ? 'x-ray.php' : 'service-details.html?service=' . urlencode($svcSlug);
                ?>
                <a href="<?= htmlspecialchars($svcHref); ?>"
                  class="related-service-card <?= $idx === 0 ? 'is-featured' : ''; ?>">
                  <div class="related-service-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                      stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <?= $svc['icon']; ?>
                    </svg>
                  </div>
                  <h4 class="related-service-name"><?= htmlspecialchars($svc['title']); ?></h4>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>
</main>

<?php
$content = ob_get_clean();
require 'layout.php';
?>