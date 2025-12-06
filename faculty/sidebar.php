<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="side">
  <div class="brand">Faculty Portal</div>
  <nav>
    <a href="faculty_dashboard.php" class="<?= $current === 'faculty_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="my_classes.php" class="<?= $current === 'my_classes.php' ? 'active' : '' ?>">My Classes</a>
    <a href="class_schedules.php" class="<?= $current === 'class_schedules.php' ? 'active' : '' ?>">Class Schedules</a>
    <a href="manage_students.php" class="<?= $current === 'manage_students.php' ? 'active' : '' ?>">Manage Students</a>
    <a href="encode_grades.php" class="<?= $current === 'encode_grades.php' ? 'active' : '' ?>">Encode Grades</a>
    <a href="notifications.php" class="<?= $current === 'notifications.php' ? 'active' : '' ?>">Notifications</a>
    <a href="settings.php" class="<?= $current === 'settings.php' ? 'active' : '' ?>">Settings</a>
    <a href="../logout.php" class="danger">Logout</a>
  </nav>
</aside>
