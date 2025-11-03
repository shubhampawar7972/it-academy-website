<?php
// submit_inquiry.php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /it_academy_website/pages/inquiry.php');
    exit;
}

$name = isset($_POST['name']) ? clean($_POST['name']) : '';
$email = isset($_POST['email']) ? clean($_POST['email']) : '';
$mobile = isset($_POST['mobile']) ? clean($_POST['mobile']) : '';
$service = isset($_POST['service']) ? clean($_POST['service']) : '';
$message = isset($_POST['message']) ? clean($_POST['message']) : '';

$errors = [];
if (empty($name)) { $errors[] = 'Name required.'; }
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email required.'; }
if (empty($mobile) || strlen(preg_replace('/\D/','',$mobile)) < 7) { $errors[] = 'Valid mobile required.'; }

if (!empty($errors)) {
    // Redirect back with error (simple approach)
    header('Location: /it_academy_website/pages/inquiry.php?error=1');
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO inquiries (name,email,mobile,service,message) VALUES (:name,:email,:mobile,:service,:message)");
    $stmt->execute([
        ':name'=>$name,
        ':email'=>$email,
        ':mobile'=>$mobile,
        ':service'=>$service,
        ':message'=>$message
    ]);
    header('Location: /it_academy_website/pages/inquiry.php?success=1');
    exit;
} catch (PDOException $e) {
    // Log error in real app
    header('Location: /it_academy_website/pages/inquiry.php?error=1');
    exit;
}
