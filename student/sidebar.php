<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="student-side">
  <div class="brand">Student Portal</div>
  <nav>
    <a href="student_dashboard.php" class="<?= $current === 'student_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="enroll.php" class="<?= $current === 'enroll.php' ? 'active' : '' ?>">Enrollment</a>
    <a href="grades.php" class="<?= $current === 'grades.php' ? 'active' : '' ?>">Grades</a>
    <a href="schedules.php" class="<?= $current === 'schedules.php' ? 'active' : '' ?>">Class Schedules</a>
    <a href="settings.php" class="<?= $current === 'settings.php' ? 'active' : '' ?>">Settings</a>
    <a href="../logout.php" class="danger">Logout</a>
  </nav>
</aside>

