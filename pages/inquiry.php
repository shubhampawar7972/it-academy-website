<?php
// pages/inquiry.php
require_once __DIR__ . '/../includes/config.php';
$pageTitle = "Inquiry - MyTech IT Academy";
$pageDescription = "Contact MyTech IT Academy for admissions, courses, and career guidance.";
$pageKeywords = "Contact IT Academy Pune, Inquiry Form Pune";
include __DIR__ . '/../includes/header.php';
?>

<h1>Send an Inquiry</h1>

<?php
// show success message if returned via GET
if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo '<div class="alert alert-success">Thank you! Your inquiry has been submitted.</div>';
}
if (isset($_GET['error']) && $_GET['error'] == '1') {
    echo '<div class="alert alert-danger">There was an error submitting your inquiry. Please try again.</div>';
}
?>

<form action="/it_academy_website/submit_inquiry.php" method="POST" class="needs-validation" novalidate>
  <div class="row g-3">
    <div class="col-md-6">
      <label for="name" class="form-label">Name *</label>
      <input type="text" class="form-control" id="name" name="name" required maxlength="100">
      <div class="invalid-feedback">Please enter your name.</div>
    </div>
    <div class="col-md-6">
      <label for="email" class="form-label">Email *</label>
      <input type="email" class="form-control" id="email" name="email" required maxlength="100">
      <div class="invalid-feedback">Please enter a valid email.</div>
    </div>
    <div class="col-md-6">
      <label for="mobile" class="form-label">Mobile *</label>
      <input type="text" class="form-control" id="mobile" name="mobile" required pattern="[0-9+ \-]{7,20}" maxlength="20">
      <div class="invalid-feedback">Please enter a valid contact number.</div>
    </div>
    <div class="col-md-6">
      <label for="service" class="form-label">Service Interested In</label>
      <select class="form-select" id="service" name="service">
        <option value="">-- Select --</option>
        <option>Full Stack Web Development</option>
        <option>Python Programming</option>
        <option>Data Science & AI</option>
      </select>
    </div>
    <div class="col-12">
      <label for="message" class="form-label">Message</label>
      <textarea class="form-control" id="message" name="message" rows="4" maxlength="1000"></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary" type="submit">Submit Inquiry</button>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
