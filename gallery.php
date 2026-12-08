<?php
ob_start();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <span class="page-hero-kicker">
                <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
            </span>
            <h1>Photo Gallery</h1>
            <p class="page-hero-subtitle">
                Take a look inside Friends X-Ray Centre in Shakurpur, New Delhi.
                Explore photos of our diagnostic facilities, imaging equipment, and patient areas.
            </p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb page-breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Photo Gallery</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<main>
    <section class="section-pad">
        <div class="container">
            <div class="text-center mx-auto mb-5 aos-init aos-animate" style="max-width: 800px;" data-aos="fade-up">
                <!-- <span class="friends-eyebrow"><i class="bi bi-image-fill"></i> Facility Tour</span>
                    <h2 class="section-title">Inside Friends X-Ray Centre</h2>
                    <p class="section-subtitle mx-auto">
                        Click any photograph below to view in full-screen lightbox mode.
                    </p> -->

                <p class="section-subtitle mx-auto">
                    Our photo gallery is coming soon. 
                </p>    
            </div>

            <!-- <div class="gallery-grid" data-aos="fade-up">
                    <a href="assets/images/about-centre.jpg" class="gallery-item glightbox"
                        data-gallery="centre-gallery-page" data-title="Reception &amp; Patient Lounge">
                        <img src="assets/images/about-centre.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Friends X-Ray Centre Reception Area">
                        <div class="gallery-overlay"><span>Reception &amp; Lounge</span></div>
                    </a>
                    <a href="assets/images/hero-imaging.jpg" class="gallery-item glightbox"
                        data-gallery="centre-gallery-page" data-title="Diagnostic Imaging Suite">
                        <img src="assets/images/hero-imaging.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Diagnostic Imaging Room">
                        <div class="gallery-overlay"><span>Diagnostic Imaging Room</span></div>
                    </a>
                    <a href="assets/images/about-lab.jpg" class="gallery-item glightbox"
                        data-gallery="centre-gallery-page" data-title="Pathology Laboratory">
                        <img src="assets/images/about-lab.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Clinical Pathology Laboratory">
                        <div class="gallery-overlay"><span>Clinical Laboratory</span></div>
                    </a>
                    <a href="assets/images/gallery-ultrasound.jpg" class="gallery-item glightbox"
                        data-gallery="centre-gallery-page" data-title="Ultrasound &amp; ECG Room">
                        <img src="assets/images/gallery-ultrasound.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Ultrasound and ECG Diagnostic Equipment">
                        <div class="gallery-overlay"><span>Ultrasound &amp; ECG Suite</span></div>
                    </a>
                    <a href="assets/images/gallery-mri-ct.jpg" class="gallery-item glightbox"
                        data-gallery="centre-gallery-page" data-title="Advanced Scanning Suite">
                        <img src="assets/images/gallery-mri-ct.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Modern Scanning Equipment Room">
                        <div class="gallery-overlay"><span>Diagnostic Scanning Suite</span></div>
                    </a>
                    <a href="assets/images/why-choose-us.jpg" class="gallery-item glightbox"
                        data-gallery="centre-gallery-page" data-title="Patient Consultation">
                        <img src="assets/images/why-choose-us.jpg"
                            onerror="this.onerror=null;this.src='assets/images/placeholder-medical.svg';"
                            alt="Patient Consultation Room">
                        <div class="gallery-overlay"><span>Patient Consultation</span></div>
                    </a>
                </div> -->
        </div>
    </section>
</main>





<?php
$content = ob_get_clean();
require 'layout.php';
?>