<?php
header('Content-Type: application/xml; charset=UTF-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    ? 'https'
    : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$baseUrl = $scheme . '://' . $host . ($baseDir !== '' ? $baseDir : '');

$pages = [
    ['path' => '/',                    'changefreq' => 'weekly',  'priority' => '1.0'],
    ['path' => '/about.php',           'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/services.php',        'changefreq' => 'weekly',  'priority' => '0.9'],
    ['path' => '/x-ray.php',           'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/ultrasound.php',      'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/ct-scan.php',         'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/mri.php',             'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/pathology.php',       'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/ecg.php',             'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/digital-imaging.php', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/health-checkups.php', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/accreditations.php',  'changefreq' => 'monthly', 'priority' => '0.7'],
    ['path' => '/gallery.php',         'changefreq' => 'monthly', 'priority' => '0.7'],
    ['path' => '/blog.php',            'changefreq' => 'weekly',  'priority' => '0.7'],
    ['path' => '/contact.php',         'changefreq' => 'monthly', 'priority' => '0.9'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $page): ?>
  <url>
    <loc><?= htmlspecialchars($baseUrl . $page['path'], ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?= date('Y-m-d'); ?></lastmod>
    <changefreq><?= $page['changefreq']; ?></changefreq>
    <priority><?= $page['priority']; ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
