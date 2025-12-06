<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';

// Approve/reject
if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    if ($action === 'approve') {
        // set status approved and create student_enrollments row
        $pdo->prepare("UPDATE enrollment_requests SET status='approved' WHERE request_id = ?")->execute([$id]);
        $row = $pdo->query("SELECT student_id, subject_id FROM enrollment_requests WHERE request_id = ".$id)->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $pdo->prepare("INSERT INTO student_enrollments (student_id, subject_id) VALUES (?, ?)")->execute([$row['student_id'], $row['subject_id']]);
            $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'approve_enrollment', ?)")->execute([$admin_email, "request_id={$id} student={$row['student_id']} subject={$row['subject_id']}"]);
        }
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE enrollment_requests SET status='rejected' WHERE request_id = ?")->execute([$id]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'reject_enrollment', ?)")->execute([$admin_email, "request_id={$id}"]);
    }
    header('Location: manage_enrollments.php'); exit;
}

$requests = $pdo->query("SELECT er.request_id, er.student_id, er.subject_id, er.status, er.created_at, s.full_name, s.email, sub.title 
                         FROM enrollment_requests er 
                         LEFT JOIN students s ON er.student_id = s.id
                         LEFT JOIN subjects sub ON er.subject_id = sub.subject_id
                         ORDER BY er.created_at DESC LIMIT 300")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Enrollments</title>
  <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Enrollment Requests</h2>
  <table class="table">
    <thead><tr><th>Req ID</th><th>Student</th><th>Subject</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($requests as $r): ?>
      <tr>
        <td><?= $r['request_id'] ?></td>
        <td><?= htmlspecialchars($r['full_name']) ?> (<?= htmlspecialchars($r['email']) ?>)</td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= $r['status'] ?></td>
        <td><?= $r['created_at'] ?></td>
        <td>
          <?php if ($r['status'] === 'pending'): ?>
            <a class="btn small" href="?action=approve&id=<?= $r['request_id'] ?>">Approve</a>
            <a class="btn small danger" href="?action=reject&id=<?= $r['request_id'] ?>" onclick="return confirm('Reject?')">Reject</a>
          <?php else: echo '-'; endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
