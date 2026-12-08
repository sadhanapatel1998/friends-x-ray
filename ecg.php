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



<?php
$content = ob_get_clean();
require 'layout.php';
?>
