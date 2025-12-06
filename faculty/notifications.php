<?php
include "../config.php";
$fid = $_SESSION['user']['id'];

$stmt = $pdo->prepare("UPDATE faculty_notifications SET is_read = 1 WHERE faculty_id = ?");
$stmt->execute([$fid]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="../assets/css/faculty_style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <h1>Notifications</h1>

    <div class="notif-list">
        <?php
            $stmt = $pdo->prepare("
                SELECT * FROM faculty_notifications
                WHERE faculty_id = ?
                ORDER BY created_at DESC
            ");
            $stmt->execute([$fid]);
            $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($notifications) === 0) {
                echo "<p>No notifications.</p>";
            }

            foreach ($notifications as $row):
        ?>
            <tr>
                <td><?= htmlspecialchars($row['message']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
