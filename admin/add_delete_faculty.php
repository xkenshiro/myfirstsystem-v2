<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') { header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_faculty') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dept = trim($_POST['department'] ?? '');
    $password = $_POST['password'] ?? 'changeme';
    if ($name && $email) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO faculty (full_name, email, password, department) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hash, $dept]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'add_faculty', ?)")->execute([$admin_email, "email=$email"]);
        $msg = "Faculty added.";
    } else { $msg = "Name and email required."; }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Check if the faculty has assigned subjects
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM faculty_subjects WHERE faculty_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        // Cannot delete: show an error message or redirect with a message
        $_SESSION['error'] = "Cannot delete this faculty. They are assigned to {$count} subject(s).";
    } else {
        // Safe to delete
        $pdo->prepare("DELETE FROM faculty WHERE id = ?")->execute([$id]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_faculty', ?)")->execute([$admin_email, "faculty_id={$id}"]);
        $_SESSION['success'] = "Faculty deleted successfully.";
    }

    header('Location: add_delete_faculty.php'); 
    exit;
}


$faculty = $pdo->query("SELECT id, full_name, email, department FROM faculty ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add / Delete Faculty</title>
  <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Add Faculty</h2>
  <?php if ($msg): ?><div class="note"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <form method="post" class="panel">
    <input type="hidden" name="action" value="add_faculty">
    <label>Full name<input name="full_name" required></label>
    <label>Email<input name="email" type="email" required></label>
    <label>Department<input name="department"></label>
    <label>Password<input name="password" type="password" placeholder="temporary password"></label>
    <button class="btn">Add Faculty</button>
  </form>

  <h3>Existing Faculty</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Dept</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($faculty as $f): ?>
      <tr>
        <td><?= $f['id'] ?></td>
        <td><?= htmlspecialchars($f['full_name']) ?></td>
        <td><?= htmlspecialchars($f['email']) ?></td>
        <td><?= htmlspecialchars($f['department']) ?></td>
        <td><a class="btn small danger" href="?delete=<?= $f['id'] ?>" onclick="return confirm('Delete faculty?')">Delete</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
