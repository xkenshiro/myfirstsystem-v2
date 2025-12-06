<?php
// superadmin/override_settings.php
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Override Settings & Permissions</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">

</head>

<body>

<?php include 'sidebar.php'; ?> 

    <div class="content">
        <h1>Override Settings & Permissions</h1>

        <div class="setting-item">
            <h3>Maintenance Mode</h3>
            <label><input type="checkbox"> Enable System Maintenance</label>
        </div>

        <div class="setting-item">
            <h3>Student Permissions</h3>
            <label><input type="checkbox" checked> Allow Registration</label><br>
            <label><input type="checkbox"> Allow Dashboard Access</label>
        </div>

        <div class="setting-item">
            <h3>Admin Permissions</h3>
            <label><input type="checkbox" checked> Allow Admin Creation</label><br>
            <label><input type="checkbox" checked> Allow Admin Login</label>
        </div>

    </div>
</div>

</body>
</html>
