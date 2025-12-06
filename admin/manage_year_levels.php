<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';

// add level
if (isset($_POST['add_level'])) {
    $level = (int)$_POST['year_level'];
    if ($level >=1 && $level <=4) {
        // insert only if not exists
        $stmt = $pdo->prepare("INSERT IGNORE INTO year_levels (year_level) VALUES (?)");
        $stmt->execute([$level]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'add_year_level', ?)")->execute([$admin_email, "year={$level}"]);
    }
    header('Location: manage_year_levels.php'); exit;
}

// delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM year_levels WHERE year_id = ?")->execute([$id]);
    $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_year_level', ?)")->execute([$admin_email, "year_id={$id}"]);
    header('Location: manage_year_levels.php'); exit;
}

$levels = $pdo->query("SELECT * FROM year_levels ORDER BY year_level")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Year Levels</title><link rel="stylesheet" href="../assets/css/admin_style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Manage Year Levels</h2>
  <form method="post" class="panel">
    <label>Year level
      <select name="year_level">
        <option value="1">1 - 1st Year</option>
        <option value="2">2 - 2nd Year</option>
        <option value="3">3 - 3rd Year</option>
        <option value="4">4 - 4th Year</option>
      </select>
    </label>
    <button name="add_level" class="btn">Add Year Level</button>
  </form>

  <h3>Existing</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Year</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($levels as $lv): ?>
      <tr>
        <td><?= $lv['year_id'] ?></td>
        <td><?= $lv['year_level'] ?></td>
        <td><a class="btn small danger" href="?delete=<?= $lv['year_id'] ?>" onclick="return confirm('Delete year level?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
