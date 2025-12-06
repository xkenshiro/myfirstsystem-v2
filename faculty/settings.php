<?php
include "../config.php";
$fid = $_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT * FROM faculty WHERE id = ?");
$stmt->execute([$fid]);
$faculty = $stmt->fetch(PDO::FETCH_ASSOC);


if (isset($_POST['update_profile'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    $conn->query("UPDATE faculty SET fullname='$fullname', email='$email' WHERE faculty_id='$fid'");
    echo "<script>alert('Profile Updated!');</script>";
}

if (isset($_POST['change_password'])) {
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE faculty SET password='$pass' WHERE faculty_id='$fid'");
    echo "<script>alert('Password Updated!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <link rel="stylesheet" href="../assets/css/faculty_style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <h1>Settings</h1>

    <h3>Update Profile</h3>
    <form method="POST">
        Full Name:<br>
        <input type="text" name="fullname" value="<?= htmlspecialchars($faculty['full_name'] ?? '') ?>"><br><br>


        Email:<br>
        <input type="email" name="email" value="<?= $faculty['email'] ?>"><br><br>

        <button name="update_profile">Update</button>
    </form>

    <hr><br>

    <h3>Change Password</h3>
    <form method="POST">
        New Password:<br>
        <input type="password" name="password" required><br><br>

        <button name="change_password">Update Password</button>
    </form>

</div>

</body>
</html>
