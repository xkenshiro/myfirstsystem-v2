<?php
require_once '../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin'){ header('Location: ../admin_login.php'); exit; }
$admin_email = $_SESSION['user']['email'] ?? 'admin';
$msg = '';

// fetch year levels to assign blocks to
$years = $pdo->query("SELECT * FROM year_levels ORDER BY year_level")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_block') {
    $year_id = (int)$_POST['year_id'];
    $block_name = trim($_POST['block_name'] ?? '');
    $capacity = max(1, (int)($_POST['capacity'] ?? 40));

    // check blocks count for this year
    $cnt = $pdo->prepare("SELECT COUNT(*) FROM blocks WHERE year_id = ?");
    $cnt->execute([$year_id]);
    $cur = (int)$cnt->fetchColumn();
    if ($cur >= 5) {
        $msg = "Cannot add more than 5 blocks for that year.";
    } else {
        $pdo->prepare("INSERT INTO blocks (year_id, block_name, capacity) VALUES (?, ?, ?)")->execute([$year_id, $block_name, $capacity]);
        $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'add_block', ?)")->execute([$admin_email, "year_id={$year_id} block={$block_name} capacity={$capacity}"]);
        header('Location: manage_blocks.php'); exit;
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM blocks WHERE block_id = ?")->execute([$id]);
    $pdo->prepare("INSERT INTO admin_logs (admin_email, action, details) VALUES (?, 'delete_block', ?)")->execute([$admin_email, "block_id={$id}"]);
    header('Location: manage_blocks.php'); exit;
}

$blocks = $pdo->query("SELECT b.block_id, b.block_name, b.capacity, b.created_at, y.year_level FROM blocks b JOIN year_levels y ON b.year_id = y.year_id ORDER BY y.year_level, b.block_name")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Blocks</title><link rel="stylesheet" href="../assets/css/admin_style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
  <h2>Manage Blocks</h2>
  <?php if ($msg): ?><div class="note"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <form method="post" class="panel">
    <input type="hidden" name="action" value="add_block">
    <label>Year
      <select name="year_id" required>
        <?php foreach ($years as $y): ?>
          <option value="<?= $y['year_id'] ?>"><?= $y['year_level'] ?> - Year</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Block name<input name="block_name" required></label>
    <label>Capacity<input name="capacity" type="number" value="40" min="1"></label>
    <button class="btn">Add Block</button>
  </form>

  <h3>Existing Blocks</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Year</th><th>Block</th><th>Capacity</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($blocks as $b): ?>
      <tr>
        <td><?= $b['block_id'] ?></td>
        <td><?= $b['year_level'] ?></td>
        <td><?= htmlspecialchars($b['block_name']) ?></td>
        <td><?= $b['capacity'] ?></td>
        <td><a class="btn small danger" href="?delete=<?= $b['block_id'] ?>" onclick="return confirm('Delete block?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="../assets/js/admin_script.js"></script>
</body>
</html>
