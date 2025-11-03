<?php
// pages/sitemap.php
require_once __DIR__ . '/../includes/config.php';
$pageTitle = "Sitemap - MyTech IT Academy";
include __DIR__ . '/../includes/header.php';
$pages = [
  ['url'=>'/it_academy_website/','title'=>'Home'],
  ['url'=>'/it_academy_website/pages/about.php','title'=>'About Us'],
  ['url'=>'/it_academy_website/pages/services.php','title'=>'Courses'],
  ['url'=>'/it_academy_website/pages/inquiry.php','title'=>'Inquiry'],
  ['url'=>'/it_academy_website/pages/privacy.php','title'=>'Privacy Policy'],
  ['url'=>'/it_academy_website/pages/terms.php','title'=>'Terms & Conditions'],
];
?>

<h1>Sitemap</h1>
<ul>
<?php foreach ($pages as $p): ?>
  <li><a href="<?php echo $p['url']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></li>
<?php endforeach; ?>
</ul>

<?php include __DIR__ . '/../includes/footer.php'; ?>
