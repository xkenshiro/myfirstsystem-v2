<?php
require_once '../config.php';

// Handle Add Admin
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO admins (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$name, $email, $pass]);
    $msg = "Admin account added successfully!";
}

// Handle Delete Admin
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM admins WHERE id=?")->execute([$id]);
    $msg = "Admin account deleted!";
}

// Fetch all admins
$admins = $pdo->query("SELECT * FROM admins ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <title>Manage Admin Accounts</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="../assets/css/sidebar.css">
  <style>
    .wrap { margin-left:260px; padding:40px; color:white; }
    table {
      width:100%;
      border-collapse:collapse;
      margin-top:20px;
      background:rgba(255,255,255,0.03);
    }
    th, td {
      padding:12px;
      border-bottom:1px solid rgba(255,255,255,0.1);
    }
    th { background:rgba(255,255,255,0.05); }
    .btn-sm {
      padding:6px 10px;
      border-radius:6px;
      background:rgba(255,255,255,0.15);
      color:white; 
      text-decoration:none;
      margin-right:6px;
    }
    .btn-del { background:#ff3b3b; }
    form input {
      width:100%; padding:10px; border-radius:8px;
      margin-bottom:10px; border:1px solid rgba(255,255,255,0.1);
      background:rgba(255,255,255,0.04); color:white;
    }
    .msg { padding:12px; background:#059669; margin-bottom:20px; border-radius:8px; }
  </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="wrap">
  <h1>Manage Admin Accounts</h1>

  <?php if (!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

  <h2>Add New Admin</h2>
  <form method="POST">
      <input type="hidden" name="action" value="add">
      <input type="text" name="full_name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required minlength="6">
      <button class="btn">Add Admin</button>
  </form>

  <h2 style="margin-top:30px;">Existing Admins</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Actions</th>
    </tr>

    <?php foreach ($admins as $a): ?>
      <tr>
        <td><?= $a['id'] ?></td>
        <td><?= htmlspecialchars($a['full_name']) ?></td>
        <td><?= htmlspecialchars($a['email']) ?></td>
        <td>
          <a class="btn-sm btn-del" 
             href="?delete=<?= $a['id'] ?>" 
             onclick="return confirm('Delete admin?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

</body>
</html>
