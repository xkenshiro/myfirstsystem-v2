<?php
require_once __DIR__ . '/../config.php'; 

// Check if logged in as faculty
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'faculty') {
    header('Location: ../login.php'); exit;
}

$faculty_id = $_SESSION['user']['id']; // Assuming 'id' is stored in session

// Fetch the subjects assigned to this faculty member
$query = "
    SELECT fs.*, s.code, s.title, b.block_name 
    FROM faculty_subjects fs
    JOIN subjects s ON fs.subject_id = s.subject_id
    JOIN blocks b ON fs.block_id = b.block_id
    WHERE fs.faculty_id = ?
";
$stmt = $pdo->prepare($query);
$stmt->execute([$faculty_id]);
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/faculty_style.css"> 
    <title>Faculty Dashboard</title>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <h1>My Teaching Load</h1>
        <p>Select a class to view students and input grades.</p>

        <?php if (count($classes) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Block</th>
                    <th>Subject Code</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $class): ?>
                <tr>
                    <td><?= htmlspecialchars($class['block_name']) ?></td>
                    <td><?= htmlspecialchars($class['code']) ?></td>
                    <td><?= htmlspecialchars($class['title']) ?></td>
                    <td>
                        <a href="encode_grades.php?subject_id=<?= $class['subject_id'] ?>&block_id=<?= $class['block_id'] ?>" class="add-btn" style="text-decoration:none; font-size:13px;">
                            View Students
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="alert alert-error">You have not been assigned any subjects yet.</div>
        <?php endif; ?>
    </div>
</body>
</html>