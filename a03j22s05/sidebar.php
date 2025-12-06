<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
  <div class="brand">Super Admin</div>
  <nav>
    <a class="nav-item" href="superadmin_dashboard.php" class="<?= $current === 'superadmin_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a class="nav-item" href="manage_admins.php" class="<?= $current === 'manage_admins.php' ? 'active' : '' ?>">Manage Admins</a>
    <a class="nav-item" href="system_monitoring.php" class="<?= $current === 'system_monitoring.php' ? 'active' : '' ?>">System Monitoring</a>
    <a class="nav-item" href="view_logs.php" class="<?= $current === 'view_logs.php' ? 'active' : '' ?>">View All Logs</a>
    <a class="nav-item" href="override_settings.php" class="<?= $current === 'override_settings.php' ? 'active' : '' ?>">Override Settings</a>
    <a class="nav-item danger" href="../logout.php" class="danger">Logout</a>
  </nav>
</aside>
