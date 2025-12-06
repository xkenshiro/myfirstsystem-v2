<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';

// Approve / reject actions (via GET)
if (isset($_GET['action'], $_GET['rid'])) {
    $action = $_GET['action'];
    $rid = (int)$_GET['rid'];

    if ($action === 'accept') {
        $pdo->prepare("UPDATE registration_requests SET status='accepted' WHERE request_id = ?")->execute([$rid]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'accept_registration', ?)")->execute([$admin_email, "request_id={$rid}"]);
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE registration_requests SET status='rejected' WHERE request_id = ?")->execute([$rid]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'reject_registration', ?)")->execute([$admin_email, "request_id={$rid}"]);
    }
    header('Location: manage_registrations.php'); exit;
}

// fetch pending
$regs = $pdo->query("SELECT r.request_id, r.student_id, r.status, r.created_at, s.full_name, s.email FROM registration_requests r LEFT JOIN students s ON r.student_id = s.id ORDER BY r.created_at DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Registrations</title>
  <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Student Registration Requests</h2>

  <table class="table">
    <thead><tr><th>Req ID</th><th>Student</th><th>Email</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($regs as $r): ?>
      <tr>
        <td><?= $r['request_id'] ?></td>
        <td><?= htmlspecialchars($r['full_name']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= $r['status'] ?></td>
        <td><?= $r['created_at'] ?></td>
        <td>
          <?php if ($r['status'] === 'pending'): ?>
            <a class="btn small" href="?action=accept&rid=<?= $r['request_id'] ?>">Accept</a>
            <a class="btn small danger" href="?action=reject&rid=<?= $r['request_id'] ?>" onclick="return confirm('Reject this registration?')">Reject</a>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/admin_script.js"></script>
</body>
</html>
