<?php
// admin/view_inquiries.php
require_once __DIR__ . '/../includes/config.php';
$pageTitle = "Admin - View Inquiries";
include __DIR__ . '/../includes/header.php';

// NOTE: This page is not protected. In production add authentication.
$stmt = $pdo->query("SELECT * FROM inquiries ORDER BY created_at DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Inquiries</h1>
<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Service</th><th>Message</th><th>Created At</th></tr></thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo htmlspecialchars($r['name']); ?></td>
        <td><?php echo htmlspecialchars($r['email']); ?></td>
        <td><?php echo htmlspecialchars($r['mobile']); ?></td>
        <td><?php echo htmlspecialchars($r['service']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($r['message'])); ?></td>
        <td><?php echo $r['created_at']; ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
