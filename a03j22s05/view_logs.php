<?php
require_once '../config.php';
$logs = $pdo->query("SELECT * FROM system_settings ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <title>View System Logs</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="../assets/css/sidebar.css">
  <style>
    .wrap { margin-left:260px; padding:40px; color:white; }
    table { width:100%; border-collapse:collapse; background:rgba(255,255,255,0.03); }
    th, td { padding:12px; border-bottom:1px solid rgba(255,255,255,0.07); }
  </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="wrap">
  <h1>System Logs</h1>
  <table>
    <tr><th>ID</th><th>Type</th><th>Message</th><th>Date</th></tr>
    <?php foreach ($logs as $l): ?>
      <tr>
        <td><?= $l['id'] ?></td>
        <td><?= htmlspecialchars($l['log_type']) ?></td>
        <td><?= htmlspecialchars($l['message']) ?></td>
        <td><?= $l['created_at'] ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

</body>
</html>
