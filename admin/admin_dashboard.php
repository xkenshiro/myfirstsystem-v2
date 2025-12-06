<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header('Location: ../admin_login.php');
    exit;
}
$admin_email = $_SESSION['user']['email'] ?? 'admin';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

  <main class="main">
    <header>
      <h1>Welcome, <?= htmlspecialchars($_SESSION['user']['full_name'] ?? $admin_email) ?></h1>
      <p class="muted">Admin dashboard overview</p>
    </header>

    <section class="grid">
      <?php
      // quick stats
      $totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
      $pendingRegs = $pdo->query("SELECT COUNT(*) FROM registration_requests WHERE status='pending'")->fetchColumn();
      $pendingEnroll = $pdo->query("SELECT COUNT(*) FROM enrollment_requests WHERE status='pending'")->fetchColumn();
      ?>
      <div class="card">Total students<br><strong><?= (int)$totalStudents ?></strong></div>
      <div class="card">Pending registrations<br><strong><?= (int)$pendingRegs ?></strong></div>
      <div class="card">Pending enrollments<br><strong><?= (int)$pendingEnroll ?></strong></div>
    </section>
  </main>

  <script src="../assets/js/admin_script.js"></script>
</body>
</html>
