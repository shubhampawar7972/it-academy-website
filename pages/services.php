<?php
// pages/services.php
require_once __DIR__ . '/../includes/config.php';
$pageTitle = "Courses - MyTech IT Academy Pune";
$pageDescription = "Explore our IT training courses: Full Stack, Python, Data Science.";
$pageKeywords = "IT Courses Pune, Web Development Course Pune, Data Science Course Pune";
include __DIR__ . '/../includes/header.php';
?>

<h1>Our Courses</h1>

<div class="row gx-4 gy-4">
  <div class="col-md-4">
    <div class="card h-100">
      <img src="/it_academy_website/assets/images/web.webp" class="card-img-top" alt="Full Stack Web Development">
      <div class="card-body">
        <h5>Full Stack Web Development</h5>
        <p>Build full web apps with HTML, CSS, JavaScript, React, Node.js, Express, and MongoDB. Real projects, placement support.</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card h-100">
      <img src="/it_academy_website/assets/images/python.webp" class="card-img-top" alt="Python Programming">
      <div class="card-body">
        <h5>Python Programming</h5>
        <p>From basics to advanced Python, including automation, Flask/Django, and data processing.</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card h-100">
      <img src="/it_academy_website/assets/images/ds.webp" class="card-img-top" alt="Data Science">
      <div class="card-body">
        <h5>Data Science & AI</h5>
        <p>Hands-on ML workflows, Pandas, NumPy, scikit-learn, and visualization tools for real data problems.</p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
