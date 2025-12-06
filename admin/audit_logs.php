<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }

$logs = $pdo->query("SELECT * FROM admin_logs ORDER BY created_at DESC LIMIT 500")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Audit Logs</title><link rel="stylesheet" href="../assets/css/admin_style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Audit Logs (admin actions)</h2>
  <table class="table">
    <thead><tr><th>#</th><th>Admin</th><th>Action</th><th>Details</th><th>When</th></tr></thead>
    <tbody>
      <?php foreach ($logs as $l): ?>
      <tr>
        <td><?= $l['log_id'] ?></td>
        <td><?= htmlspecialchars($l['admin_email']) ?></td>
        <td><?= htmlspecialchars($l['action']) ?></td>
        <td style="max-width:600px; white-space:pre-wrap;"><?= htmlspecialchars($l['details']) ?></td>
        <td><?= $l['created_at'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
