<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="side">
  <div class="brand">Admin Portal</div>
  <nav>
    <a href="admin_dashboard.php" class="<?= $current === 'admin_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="manage_users.php" class="<?= $current === 'manage_users.php' ? 'active' : '' ?>">Manage Users</a>
    <a href="add_delete_students.php" class="<?= $current === 'add_delete_students.php' ? 'active' : '' ?>">Add/Delete Students</a>
    <a href="add_delete_faculty.php" class="<?= $current === 'add_delete_faculty.php' ? 'active' : '' ?>">Add/Delete Faculty</a>
    <a href="manage_registrations.php" class="<?= $current === 'manage_registrations.php' ? 'active' : '' ?>">Manage Registrations</a>
    <a href="manage_enrollments.php" class="<?= $current === 'manage_enrollments.php' ? 'active' : '' ?>">Manage Enrollments</a>
    <a href="manage_courses.php" class="<?= $current === 'manage_courses.php' ? 'active' : '' ?>">Courses/Subjects</a>
    <a href="admin_assign_subject.php" class="<?= $current === 'admin_assign_subject.php' ? 'active' : '' ?>">Assign Subjects</a>
    <a href="manage_year_levels.php" class="<?= $current === 'manage_year_levels.php' ? 'active' : '' ?>">Year Levels</a>
    <a href="manage_blocks.php" class="<?= $current === 'manage_blocks.php' ? 'active' : '' ?>">Blocks</a>
    <a href="audit_logs.php" class="<?= $current === 'audit_logs.php' ? 'active' : '' ?>">Audit Logs</a>
    <a href="settings.php" class="<?= $current === 'settings.php' ? 'active' : '' ?>">Settings</a>
    <a href="../logout.php" class="danger">Logout</a>
  </nav>
</aside>
