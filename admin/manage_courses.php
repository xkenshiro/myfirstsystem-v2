<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';

// add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_subject') {
    $code = trim($_POST['code'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $units = (int)($_POST['units'] ?? 3);
    if ($code && $title) {
        $stmt = $pdo->prepare("INSERT INTO subjects (code, title, units) VALUES (?, ?, ?)");
        $stmt->execute([$code, $title, $units]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'add_subject', ?)")->execute([$admin_email, "code={$code}"]);
        header('Location: manage_courses.php'); exit;
    }
}

// delete ?delete=#
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM subjects WHERE subject_id = ?")->execute([$id]);
    $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_subject', ?)")->execute([$admin_email, "subject_id={$id}"]);
    header('Location: manage_courses.php'); exit;
}

$subjects = $pdo->query("SELECT * FROM subjects ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Subjects</title><link rel="stylesheet" href="../assets/css/admin_style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Manage Subjects / Courses</h2>

  <form class="panel" method="post">
    <input type="hidden" name="action" value="add_subject">
    <label>Code<input name="code" required></label>
    <label>Title<input name="title" required></label>
    <label>Units<input name="units" type="number" value="3" min="1" max="6"></label>
    <button class="btn">Add Subject</button>
  </form>

  <h3>Existing Subjects</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Code</th><th>Title</th><th>Units</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($subjects as $sub): ?>
      <tr>
        <td><?= $sub['subject_id'] ?></td>
        <td><?= htmlspecialchars($sub['code']) ?></td>
        <td><?= htmlspecialchars($sub['title']) ?></td>
        <td><?= $sub['units'] ?></td>
        <td><a class="btn small danger" href="?delete=<?= $sub['subject_id'] ?>" onclick="return confirm('Delete subject?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
