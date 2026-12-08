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



<?php
$content = ob_get_clean();
require 'layout.php';
?>
