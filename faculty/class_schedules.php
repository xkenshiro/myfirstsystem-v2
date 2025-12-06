<?php
include "../config.php";
$fid = $_SESSION['user']['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Class Schedules</title>
    <link rel="stylesheet" href="../assets/css/faculty_style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <h1>Class Schedules</h1>

    <table>
        <tr>
            <th>Subject</th>
            <th>Day</th>
            <th>Time</th>
            <th>Room</th>
        </tr>

        <?php
            $stmt = $pdo->prepare("
                SELECT s.code, cs.day_of_week, cs.start_time, cs.end_time, cs.room
                FROM class_schedules cs
                JOIN faculty_subjects fs ON cs.faculty_subject_id = fs.id
                JOIN subjects s ON fs.subject_id = s.subject_id
                WHERE fs.faculty_id = ?
            ");
            $stmt->execute([$fid]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['code']) ?></td>
                <td><?= htmlspecialchars($row['day_of_week']) ?></td>
                <td><?= htmlspecialchars($row['start_time']) ?> - <?= htmlspecialchars($row['end_time']) ?></td>
                <td><?= htmlspecialchars($row['room']) ?></td>
            </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
