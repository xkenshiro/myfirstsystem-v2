<?php
require_once "../config.php";

// Protect admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../admin_login.php");
    exit;
}

// CREATE
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_year"])) {

    $ay = trim($_POST["year"]);

    if ($ay !== "") {

        // Check if the academic year already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM academic_years WHERE label = ?");
        $stmt->execute([$ay]);
        $exists = $stmt->fetchColumn();

        if ($exists) {
            echo "<p style='color:red'>This academic year already exists.</p>";
        } else {
            // Insert new academic year
            $stmt = $pdo->prepare("INSERT INTO academic_years (label) VALUES (?)");
            $stmt->execute([$ay]);
            echo "<p style='color:lightgreen'>Academic year added successfully.</p>";
        }

    } else {
        echo "<p style='color:red'>Please enter an academic year.</p>";
    }
}




// SET ACTIVE YEAR
if (isset($_GET['activate'])) {
    $id = (int)$_GET['activate'];

    // Set all inactive
    $pdo->query("UPDATE academic_years SET is_active = 0");

    // Set chosen active
    $stmt = $pdo->prepare("UPDATE academic_years SET is_active = 1 WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: academic_years.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM academic_years WHERE id = ? AND is_active = 0");
    $stmt->execute([$id]);
    header("Location: academic_years.php");
    exit;
}

// Fetch list of academic years
$list = $pdo->query("SELECT * FROM academic_years ORDER BY ay_id DESC")->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html>
<head>
    <title>Academic Year Management</title>
    <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main">
    <h2>Academic Year Management</h2>

    <div class="card">
        <form method="POST">
            <label>Academic Year (e.g., 2024–2025)</label>
            <input type="text" name="year" required>
            <button type="submit" name="add_year">Add Year</button>
        </form>
    </div>

    <table class="table">
    <tr>
        <th>ID</th>
        <th>Academic Year</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($list)): ?>
        <?php foreach ($list as $row): ?>
            <tr>
                <td><?= $row['ay_id'] ?></td>
                <td><?= $row['label'] ?></td>

                <td class="btn small danger">
                    <a href="edit_ay.php?id=<?= $row['ay_id'] ?>">Edit</a>
                    <a href="delete_ay.php?id=<?= $row['ay_id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">No academic years found.</td></tr>
    <?php endif; ?>
</table>


</div>

</body>
</html>
