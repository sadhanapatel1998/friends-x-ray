<?php
ob_start();

$accDir = __DIR__ . '/assets/images/accreditations';
$accFiles = is_dir($accDir)
    ? glob($accDir . '/*.{jpg,jpeg,png,webp,svg,JPG,JPEG,PNG,WEBP,SVG}', GLOB_BRACE) ?: []
    : [];

$findAccImage = static function (string $keyword, string $fallback) use ($accFiles): string {
    foreach ($accFiles as $file) {
        if (stripos(basename($file), $keyword) !== false) {
            return 'assets/images/accreditations/' . rawurlencode(basename($file));
        }
    }
    return $fallback;
};

$accreditations = [
    [
        'title' => 'NABH Accredited Centre',
        'badge' => 'Patient Safety & Care',
        'image' => $findAccImage('nabh', 'assets/images/logo-nabh.svg'),
        'fallback' => 'assets/images/logo-nabh.svg',
        'description' => 'Aligned with National Accreditation Board for Hospitals & Healthcare Providers guidelines for patient safety, hygiene, and clinical care quality.',
    ],
    [
        'title' => 'NABL Accredited Laboratory',
        'badge' => 'Laboratory Quality',
        'image' => $findAccImage('nabl', 'assets/images/logo-nabl.svg'),
        'fallback' => 'assets/images/logo-nabl.svg',
        'description' => 'Focused on National Accreditation Board for Testing and Calibration Laboratories standards for dependable laboratory testing workflows.',
    ],
    [
        'title' => 'QCI Recommended Centre',
        'badge' => 'Quality Council of India',
        'image' => $findAccImage('qci', 'assets/images/logo-qci.svg'),
        'fallback' => 'assets/images/logo-qci.svg',
        'description' => 'Guided by Quality Council of India recommendations supporting continuous quality improvement across diagnostic operations.',
    ],
    [
        'title' => 'ANSI Standards Alignment',
        'badge' => 'Process Consistency',
        'image' => $findAccImage('ansi', 'assets/images/logo-ansi.svg'),
        'fallback' => 'assets/images/logo-ansi.svg',
        'description' => 'Adhering to structured process documentation and technical consistency inspired by ANSI quality principles.',
    ],
];
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <span class="page-hero-kicker">
                <i class="bi bi-patch-check-fill"></i> Friends X-Ray Centre
            </span>
            <h1>Accreditations &amp; Quality</h1>
            <p class="page-hero-subtitle">
                Committed to disciplined diagnostic workflows aligned with recognized national and international quality
                standards.
            </p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb page-breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Accreditations</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<main>
    <section class="section-pad bg-light-fx">
        <div class="container">
            <div class="row align-items-end mb-5 g-3">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="friends-eyebrow"><i class="bi bi-patch-check-fill"></i> Quality Recognition</span>
                    <h2 class="section-title mb-0">Recognized Standards &amp; Accreditations</h2>
                </div>
                <div class="col-lg-5" data-aos="fade-up">
                    <p class="mb-0">
                        Friends X-Ray Centre prioritizes disciplined diagnostic practices aligned with recognized
                        national and international quality frameworks.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($accreditations as $index => $acc): ?>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?= $index * 60; ?>">
                        <article class="accreditation-card">
                            <div class="accreditation-logo-box">
                                <img src="<?= htmlspecialchars($acc['image']); ?>"
                                    onerror="this.onerror=null;this.src='<?= htmlspecialchars($acc['fallback']); ?>';"
                                    alt="<?= htmlspecialchars($acc['title']); ?>">
                            </div>
                            <div class="accreditation-content">
                                <span class="service-tag"><?= htmlspecialchars($acc['badge']); ?></span>
                                <h3><?= htmlspecialchars($acc['title']); ?></h3>
                                <p class="mb-0"><?= htmlspecialchars($acc['description']); ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($accFiles)): ?>
                <div class="mt-5 pt-4 border-top">
                    <div class="row align-items-end mb-4 g-3">
                        <div class="col-lg-8" data-aos="fade-up">
                            <span class="friends-eyebrow"><i class="bi bi-award-fill"></i> Accreditation Gallery</span>
                            <h2 class="section-title mb-0">Certificates &amp; Recognition</h2>
                        </div>
                    </div>

                    <div class="row g-4" data-aos="fade-up">
                        <?php foreach ($accFiles as $file):
                            $fileName = basename($file);
                            $fileUrl = 'assets/images/accreditations/' . rawurlencode($fileName);
                            $label = ucwords(str_replace(['-', '_'], ' ', pathinfo($fileName, PATHINFO_FILENAME)));
                            ?>
                            <div class="col-sm-6 col-lg-3">
                                <div class="friends-gallery-card">
                                    <a href="<?= htmlspecialchars($fileUrl); ?>" class="friends-gallery-thumb glightbox"
                                        data-gallery="accreditations-gallery" data-title="<?= htmlspecialchars($label); ?>">
                                        <img src="<?= htmlspecialchars($fileUrl); ?>" alt="<?= htmlspecialchars($label); ?>">
                                        <span class="friends-gallery-tag">Accreditation</span>
                                    </a>
                                    <div class="friends-gallery-body p-3">
                                        <h4 class="h6 mb-0"><?= htmlspecialchars($label); ?></h4>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
$content = ob_get_clean();
require 'layout.php';
?>