<?php
if (!isset($pageTitle)) { $pageTitle = "MyTech IT Academy"; }
if (!isset($pageDescription)) { $pageDescription = "Best Computer Training Institute in Pune"; }
if (!isset($pageKeywords)) { $pageKeywords = "Computer Training Pune, IT Academy Pune, Web Development Course"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php 
require_once __DIR__.'/functions.php'; 
print_meta($pageTitle, $pageDescription, $pageKeywords); 
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/it_academy_website/assets/css/style.css">

<!-- ✅ Favicon -->
<link rel="icon" type="image/png" href="/it_academy_website/assets/images/logo.png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


</head>
<body>
<!-- ✅ Navbar with logo -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a href="/it_academy_website/index.php" class="navbar-brand d-flex align-items-center">
      <img src="/it_academy_website/assets/images/logo.png" alt="MyTech IT Academy Logo" height="50" class="me-2">
      <span class="fw-bold text-primary">MyTech IT Academy</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/it_academy_website/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/it_academy_website/pages/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/it_academy_website/pages/services.php">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="/it_academy_website/pages/inquiry.php">Inquiry</a></li>
        <li class="nav-item"><a class="nav-link" href="/it_academy_website/pages/terms.php">Terms</a></li>
        <li class="nav-item"><a class="nav-link" href="/it_academy_website/pages/privacy.php">Privacy</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container mt-4">
