<?php
// sitemap.xml.php
header('Content-Type: application/xml; charset=utf-8');
$base = 'http://localhost/it_academy_website';
$pages = ['/', '/pages/about.php', '/pages/services.php', '/pages/inquiry.php', '/pages/privacy.php', '/pages/terms.php'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $p): ?>
  <url>
    <loc><?php echo $base . $p; ?></loc>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
<?php endforeach; ?>
</urlset>
