<?php
include "../config.php";
$fid = $_SESSION['user']['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Classes</title>
    <link rel="stylesheet" href="../assets/css/faculty_style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <h1>My Classes</h1>

    <table>
        <tr>
            <th>Subject Code</th>
            <th>Subject Title</th>
            <th>Year Level</th>
            <th>Block</th>
        </tr>

        <?php
            $stmt = $pdo->prepare("
                SELECT fs.id AS fsid, s.code, s.title, y.year_level, b.block_name
                FROM faculty_subjects fs
                JOIN subjects s ON fs.subject_id = s.subject_id
                JOIN year_levels y ON fs.year_id = y.year_id
                JOIN blocks b ON fs.block_id = b.block_id
                WHERE fs.faculty_id = ?
            ");
            $stmt->execute([$fid]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['code']) ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['year_level']) ?></td>
                <td><?= htmlspecialchars($row['block_name']) ?></td>
            </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
