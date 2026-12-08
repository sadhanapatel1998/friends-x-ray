<?php require_once __DIR__ . '/includes/seo.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($seoTitle); ?></title>
    <meta name="description" content="<?= htmlspecialchars($seoDescription); ?>">
    <meta name="keywords" content="<?= htmlspecialchars($seoKeywords); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl); ?>">

    <!-- Open Graph / Social Meta -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Friends X-Ray Centre – Diagnostics &amp; Imaging">
    <meta property="og:title" content="<?= htmlspecialchars($seoTitle); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seoDescription); ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seoOgImage); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($seoTitle); ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seoDescription); ?>">

    <?php if ($currentPage === 'index.php'): ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "MedicalClinic",
      "name": "Friends X-Ray Centre – Diagnostics & Imaging",
      "url": <?= json_encode($canonicalUrl, JSON_UNESCAPED_SLASHES); ?>,
      "telephone": "+91-98105-33520",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Yadav Market, WZ 2, Road No. 43, Shakurpur Village, Shakurpur",
        "addressLocality": "New Delhi",
        "addressRegion": "Delhi",
        "postalCode": "110034",
        "addressCountry": "IN"
      }
    }
    </script>
    <?php endif; ?>

    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon/android-chrome-512x512.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
    <link rel="manifest" href="assets/favicon/site.webmanifest">


    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Raleway:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">
    
</head>

<body>

    <?php require_once("includes/header.php"); ?>
    <?= $content ?? ''; ?>
    <?php require_once('includes/footer.php') ?>

    <!-- Floating WhatsApp, Call & Back-to-Top Buttons -->
    <div class="floating-actions">
        <a href="https://wa.me/919810533520?text=Hello%20Friends%20X-Ray%20Centre%2C%20I%20would%20like%20to%20enquire%20about%20a%20diagnostic%20test."
            target="_blank" rel="noopener noreferrer"
            class="float-btn float-btn-whatsapp" aria-label="Chat on WhatsApp"
            title="WhatsApp +91 98105 33520">
            <i class="bi bi-whatsapp"></i>
        </a>
        <a href="tel:+919810533520" class="float-btn float-btn-call" aria-label="Call Friends X-Ray Centre"
            title="Call +91 98105 33520">
            <i class="bi bi-telephone-fill"></i>
        </a>
        <button type="button" id="backToTopBtn" class="float-btn float-btn-top" aria-label="Back to top"
            title="Back to top">
            <i class="bi bi-arrow-up"></i>
        </button>
    </div>

    <!-- Vendor JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>