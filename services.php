<?php
ob_start();
require_once __DIR__ . '/includes/data.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <span class="page-hero-kicker">
        <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
      </span>
      <h1>Our Services</h1>
      <p class="page-hero-subtitle">
        Explore diagnostic imaging, laboratory tests, ECG, and preventive
        health checkups at Friends X-Ray Centre in Shakurpur, New Delhi.
      </p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb page-breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Services</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<main>
  <section id="services" class="section-pad bg-light-fx">
    <div class="container">
      <div class="row align-items-center text-center mb-5 g-3">
        <div class="col-lg-8 mx-auto" data-aos="fade-up">
          <span class="friends-eyebrow">
            <i class="bi bi-activity"></i>
            Our Diagnostic Services
          </span>
          <h2 class="section-title mb-0">
            Our Diagnostic Tests &amp; Imaging Services
          </h2>
          <p class="mb-3">
            Access diagnostic services designed to support accurate
            medical evaluation and informed healthcare decisions.
          </p>
        </div>
      </div>

      <div class="row g-4" data-aos="fade-up">
        <?php foreach ($services as $service): ?>
          <div class="col-md-6 col-lg-4">
            <article class="service-card">
              <div class="service-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                  stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <?= $service['icon']; ?>
                </svg>
              </div>
              <h3><?= htmlspecialchars($service['title']); ?></h3>
              <p><?= htmlspecialchars($service['description']); ?></p>
              <a href="service-details.php?service=<?= urlencode($service['slug']); ?>" class="service-read-more">
                Read More
                <i class="bi bi-arrow-right"></i>
              </a>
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