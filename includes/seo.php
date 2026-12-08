<?php
/**
 * Central SEO Metadata & Automatic Canonical URL Helper
 * Included in layout.php for all PHP pages.
 */

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    ? 'https'
    : 'http';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$requestPath = strtok($_SERVER['REQUEST_URI'] ?? '/index.php', '?') ?: '/';
$baseDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

// Clean canonical URL (maps /index.php to directory root /)
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
if ($currentPage === 'index.php') {
    $canonicalPath = ($baseDir !== '' ? $baseDir : '') . '/';
} else {
    $canonicalPath = $requestPath;
}
$canonicalUrl = $scheme . '://' . $host . $canonicalPath;
$siteBaseUrl  = $scheme . '://' . $host . ($baseDir !== '' ? $baseDir : '');

$seoMap = [
    'index.php' => [
        'title' => 'Friends X-Ray Centre – Diagnostics & Imaging | Shakurpur, New Delhi',
        'description' => 'Friends X-Ray Centre – Diagnostics & Imaging in Shakurpur, New Delhi. Reliable diagnostic and imaging services with quality, accuracy, and compassionate patient care.',
        'keywords' => 'Friends X-Ray Centre, Diagnostics and Imaging Shakurpur, X-Ray New Delhi, Ultrasound, CT Scan, MRI, Pathology, ECG, Health Checkups',
    ],
    'about.php' => [
        'title' => 'About Us | Friends X-Ray Centre – Diagnostics & Imaging',
        'description' => 'Learn about Friends X-Ray Centre in Shakurpur Village, New Delhi—committed to quality diagnostic standards, patient comfort, and dependable reporting.',
        'keywords' => 'About Friends X-Ray Centre, Diagnostic Centre Shakurpur, NABH NABL QCI quality focus',
    ],
    'services.php' => [
        'title' => 'Diagnostic Services | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'Explore proposed diagnostic and imaging service categories at Friends X-Ray Centre including X-Ray, Ultrasound, CT Scan, MRI, Pathology, ECG, and Health Checkups.',
        'keywords' => 'Diagnostic Services New Delhi, X-Ray, Ultrasound, CT Scan, MRI, Pathology, ECG, Health Checkups',
    ],
    'accreditations.php' => [
        'title' => 'Accreditations & Quality | Friends X-Ray Centre – New Delhi',
        'description' => 'Quality recognition and standards alignment at Friends X-Ray Centre including NABH, NABL, QCI, and ANSI frameworks.',
        'keywords' => 'NABH Accredited Centre, NABL Accredited Laboratory, QCI Recommended Centre, ANSI Standards',
    ],
    'gallery.php' => [
        'title' => 'Centre & Equipment Gallery | Friends X-Ray Centre – New Delhi',
        'description' => 'View photographs of Friends X-Ray Centre reception, diagnostic imaging suites, and clinical laboratory facilities in Shakurpur, New Delhi.',
        'keywords' => 'Friends X-Ray Centre Gallery, Diagnostic Centre Photos Shakurpur, Imaging Room',
    ],
    'blog.php' => [
        'title' => 'Health Insights & Diagnostic Articles | Friends X-Ray Centre',
        'description' => 'Read diagnostic preparation guides, imaging insights, and preventive health checkup articles from Friends X-Ray Centre.',
        'keywords' => 'Diagnostic Preparation Guide, X-Ray Insights, Preventive Health Articles',
    ],
    'contact.php' => [
        'title' => 'Contact & Appointment | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'Visit Friends X-Ray Centre at Yadav Market, WZ 2, Road No. 43, Shakurpur Village, New Delhi – 110034 or call +91 98105 33520.',
        'keywords' => 'Contact Friends X-Ray Centre, Diagnostic Appointment Shakurpur, +91 98105 33520',
    ],
    'x-ray.php' => [
        'title' => 'Digital X-Ray Imaging | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'Digital X-Ray imaging services and patient preparation guidance at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'Digital X-Ray Shakurpur, Chest X-Ray, Bone X-Ray, Spine X-Ray New Delhi',
    ],
    'ultrasound.php' => [
        'title' => 'Ultrasound & Sonography | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'Ultrasound and sonography diagnostic evaluation and preparation guidance at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'Ultrasound Shakurpur, Sonography New Delhi, Abdominal Ultrasound, Pelvic Ultrasound',
    ],
    'ct-scan.php' => [
        'title' => 'CT Scan Services | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'CT Scan diagnostic imaging overview and patient preparation guidance at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'CT Scan Shakurpur, Computed Tomography New Delhi, Head CT, Chest CT',
    ],
    'mri.php' => [
        'title' => 'MRI Diagnostics | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'MRI diagnostic imaging overview and safety screening guidance at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'MRI Shakurpur, Magnetic Resonance Imaging New Delhi, Brain MRI, Spine MRI',
    ],
    'pathology.php' => [
        'title' => 'Clinical Pathology Laboratory | Friends X-Ray Centre – New Delhi',
        'description' => 'Pathology blood and clinical sample testing guidance at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'Pathology Lab Shakurpur, Blood Tests New Delhi, Clinical Laboratory',
    ],
    'ecg.php' => [
        'title' => 'ECG & Cardiac Screening | Friends X-Ray Centre – Shakurpur, New Delhi',
        'description' => 'Resting 12-lead ECG testing and patient preparation guidance at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'ECG Shakurpur, Electrocardiogram New Delhi, Heart Rhythm Test',
    ],
    'digital-imaging.php' => [
        'title' => 'Digital Imaging Solutions | Friends X-Ray Centre – New Delhi',
        'description' => 'Modern digital diagnostic imaging capture and clinical review support at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'Digital Imaging Shakurpur, Medical Imaging New Delhi',
    ],
    'health-checkups.php' => [
        'title' => 'Preventive Health Checkups | Friends X-Ray Centre – New Delhi',
        'description' => 'Basic, Comprehensive, and Full Body preventive health checkup packages at Friends X-Ray Centre, Shakurpur, New Delhi.',
        'keywords' => 'Health Checkup Packages Shakurpur, Preventive Health Screening New Delhi',
    ],
];

$seoData = $seoMap[$currentPage] ?? $seoMap['index.php'];
$seoTitle       = $pageTitle ?? $seoData['title'];
$seoDescription = $pageDescription ?? $seoData['description'];
$seoKeywords    = $pageKeywords ?? $seoData['keywords'];
$seoOgImage     = $siteBaseUrl . '/assets/images/logo/logo.png';
