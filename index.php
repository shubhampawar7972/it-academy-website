<?php
// index.php
require_once __DIR__ . '/includes/config.php';
$pageTitle = "MyTech IT Academy - Best Computer Training in Pune";
$pageDescription = "Join MyTech IT Academy for top IT training in Full Stack, Python, and Data Science with expert instructors.";
$pageKeywords = "Computer Training Pune, IT Academy Pune, Web Development Course";
$schema = [
  "@context"=>"https://schema.org",
  "@type"=>"LocalBusiness",
  "name"=>"MyTech IT Academy",
  "image"=>"http://localhost/it_academy_website/assets/images/logo.png",
  "address"=>["@type"=>"PostalAddress","streetAddress"=>"FC Road","addressLocality"=>"Pune","addressRegion"=>"Maharashtra","postalCode"=>"411004","addressCountry"=>"IN"],
  "telephone"=>"+91 98765 43210",
  "url"=>"http://localhost/it_academy_website"
];
$jsonLD = '<script type="application/ld+json">'.json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>';

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<div class="text-center p-5 bg-light rounded shadow-sm mb-4">
  <h1 class="display-5 fw-bold">Empowering Your IT Career with Quality Training</h1>
  <p class="lead">Learn in-demand technologies like Python, Full Stack, and Data Science from certified professionals.</p>
  <a href="/it_academy_website/pages/inquiry.php" class="btn btn-primary btn-lg mt-3">Enroll Now</a>
</div>

<section class="mb-5">
  <h2 class="text-center mb-4">About MyTech IT Academy</h2>
  <p class="text-center w-75 mx-auto">MyTech IT Academy is one of Pune’s leading computer training institutes, offering practical, industry-oriented learning in programming, web development, and emerging technologies. Our mission is to bridge the gap between learning and real-world application.</p>
</section>

<section class="mb-5">
  <h2 class="text-center mb-4">Our Popular Courses</h2>
  <div class="row gx-4 gy-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="/it_academy_website/assets/images/web.jpg" class="card-img-top" alt="Full Stack Web Development">
        <div class="card-body">
          <h5 class="card-title">Full Stack Web Development</h5>
          <p class="card-text">Master HTML, CSS, JavaScript, React, Node.js, and MongoDB with real-world projects.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <img src="/it_academy_website/assets/images/python.jpg" class="card-img-top" alt="Python Programming">
        <div class="card-body">
          <h5 class="card-title">Python Programming</h5>
          <p class="card-text">Learn Python fundamentals, data handling, automation, and web frameworks.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <img src="/it_academy_website/assets/images/ds.png" class="card-img-top" alt="Data Science">
        <div class="card-body">
          <h5 class="card-title">Data Science & AI</h5>
          <p class="card-text">Hands-on projects in Machine Learning, Data Visualization, and predictive modeling.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-light py-5">
  <div class="container text-center">
    <h2 class="mb-4">What Our Students Say</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="p-3 border rounded bg-white shadow-sm">
          <p>"The trainers are amazing! I learned web development from scratch and got placed within 3 months."</p>
          <h6>— Neha Patil</h6>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-3 border rounded bg-white shadow-sm">
          <p>"MyTech helped me master Python and land my first developer job. Excellent teaching!"</p>
          <h6>— Rajesh Singh</h6>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-3 border rounded bg-white shadow-sm">
          <p>"Practical training, real projects, and full placement support. Highly recommended!"</p>
          <h6>— Pooja Mehta</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="text-center py-5">
  <h3>Ready to start?</h3>
  <a href="/it_academy_website/pages/inquiry.php" class="btn btn-success btn-lg mt-3">Contact Us</a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
