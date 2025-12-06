<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') { header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';

// handle deletion via GET params ?type=student&id=#
if (isset($_GET['delete_type'], $_GET['id'])) {
    $type = $_GET['delete_type'];
    $id = (int)$_GET['id'];
    if ($type === 'student') {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_student', ?)")->execute([$admin_email, "student_id={$id}"]);
    } elseif ($type === 'faculty') {
        $stmt = $pdo->prepare("DELETE FROM faculty WHERE id = ?");
        $stmt->execute([$id]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_faculty', ?)")->execute([$admin_email, "faculty_id={$id}"]);
    } elseif ($type === 'admin') {
        // prevent deleting ourselves accidentally
        $stmt = $pdo->prepare("SELECT email FROM admins WHERE id = ?");
        $stmt->execute([$id]); $row = $stmt->fetch();
        if ($row && $row['email'] === $admin_email) {
            $msg = "Cannot delete your own account.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$id]);
            $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_admin', ?)")->execute([$admin_email, "admin_id={$id}"]);
        }
    }
    header('Location: manage_users.php'); exit;
}

// fetch lists
$students = $pdo->query("SELECT id, full_name, email, created_at FROM students ORDER BY id DESC LIMIT 200")->fetchAll();
$faculty = $pdo->query("SELECT id, full_name, email, department, created_at FROM faculty ORDER BY id DESC LIMIT 200")->fetchAll();
$admins = $pdo->query("SELECT id, full_name, email, role, created_at FROM admins ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Users</title>
  <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>


<main class="main">
  <h2>Manage Users</h2>

  <h3>Students</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Joined</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($students as $s): ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['full_name']) ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><?= $s['created_at'] ?></td>
        <td><a class="btn small danger" href="?delete_type=student&id=<?= $s['id'] ?>" onclick="return confirm('Delete student?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h3>Faculty</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Dept</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($faculty as $f): ?>
      <tr>
        <td><?= $f['id'] ?></td>
        <td><?= htmlspecialchars($f['full_name']) ?></td>
        <td><?= htmlspecialchars($f['email']) ?></td>
        <td><?= htmlspecialchars($f['department']) ?></td>
        <td><a class="btn small danger" href="?delete_type=faculty&id=<?= $f['id'] ?>" onclick="return confirm('Delete faculty?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h3>Admins</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($admins as $a): ?>
      <tr>
        <td><?= $a['id'] ?></td>
        <td><?= htmlspecialchars($a['full_name']) ?></td>
        <td><?= htmlspecialchars($a['email']) ?></td>
        <td><?= htmlspecialchars($a['role']) ?></td>
        <td><a class="btn small danger" href="?delete_type=admin&id=<?= $a['id'] ?>" onclick="return confirm('Delete admin?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
