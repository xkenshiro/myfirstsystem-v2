<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') { header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';
$msg = '';

// Add student (simple fields). In production add validation/email uniqueness/CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_student') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? 'changeme';

    if ($name && $email) {
        // Check if email already exists
        $check = $pdo->prepare("SELECT id FROM students WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $msg = "Email already exists!";
        } else {
            // Insert new student
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO students (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);

            // Log admin action
            $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'add_student', ?)")->execute([$admin_email, "email=$email"]);

            $msg = "Student added.";
        }
    } else {
        $msg = "Name and email required.";
    }
}


// Delete via GET ?delete=
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$id]);
    $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_student', ?)")->execute([$admin_email, "student_id={$id}"]);
    header('Location: add_delete_students.php'); exit;
}

$students = $pdo->query("SELECT id, full_name, email, created_at FROM students ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add / Delete Students</title>
  <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Add Student</h2>
  <?php if ($msg): ?><div class="note"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <form method="post" class="panel">
    <input type="hidden" name="action" value="add_student">
    <label>Full name<input name="full_name" required></label>
    <label>Email<input name="email" type="email" required></label>
    <label>Password<input name="password" type="password" placeholder="temporary password"></label>
    <button class="btn">Add Student</button>
  </form>

  <h3>Existing Students</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($students as $s): ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['full_name']) ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><a class="btn small danger" href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete student?')">Delete</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
