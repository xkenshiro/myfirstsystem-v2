<?php
include "../config.php";
$fid = $_SESSION['user']['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="../assets/css/faculty_style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <h1>Manage Students</h1>

    <form method="GET">
        <label>Select Class:</label>
        <select name="fsid" required>
            <option value="">-- Choose Class --</option>
            <?php
            $q = $conn->query("
                SELECT fs.id, s.code, s.title, y.year_level, b.block_name
                FROM faculty_subjects fs
                JOIN subjects s ON fs.subject_id = s.subject_id
                JOIN year_levels y ON fs.year_id = y.year_id
                JOIN blocks b ON fs.block_id = b.block_id
                WHERE fs.faculty_id='$fid'
            ");

            while ($row = $q->fetch_assoc()):
            ?>
            <option value="<?= $row['id'] ?>">
                <?= $row['code'] ?> - <?= $row['title'] ?> (Y<?= $row['year_level'] ?>-<?= $row['block_name'] ?>)
            </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">View Students</button>
    </form>

    <br><br>

    <?php if (isset($_GET['fsid'])): ?>
        <table>
            <tr>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Email</th>
            </tr>

            <?php
            $fsid = $_GET['fsid'];
            $students = $conn->query("
                SELECT s.student_id, s.fullname, s.email
                FROM class_enrollments ce
                JOIN students s ON ce.student_id = s.student_id
                WHERE ce.faculty_subject_id='$fsid'
            ");

            while ($row = $students->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['student_id'] ?></td>
                <td><?= $row['fullname'] ?></td>
                <td><?= $row['email'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>

</div>
</body>
</html>
