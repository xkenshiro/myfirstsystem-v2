<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';

if (isset($_POST['save'])) {
    $k = trim($_POST['key']);
    $v = trim($_POST['value']);
    if ($k !== '') {
        $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?")->execute([$k, $v, $v]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'save_setting', ?)")->execute([$admin_email, "key={$k}"]);
    }
    header('Location: settings.php'); exit;
}

$settings = $pdo->query("SELECT * FROM system_settings ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Settings</title><link rel="stylesheet" href="../assets/css/admin_style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>System Settings</h2>
  <form method="post" class="panel">
    <label>Key<input name="key" required></label>
    <label>Value<textarea name="value" rows="4"></textarea></label>
    <button name="save" class="btn">Save</button>
  </form>

  <h3>Existing Settings</h3>
  <table class="table">
    <thead><tr><th>Key</th><th>Value</th></tr></thead>
    <tbody>
      <?php foreach ($settings as $s): ?>
        <tr><td><?= htmlspecialchars($s['setting_key']) ?></td><td style="max-width:700px; white-space:pre-wrap;"><?= htmlspecialchars($s['setting_value']) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
