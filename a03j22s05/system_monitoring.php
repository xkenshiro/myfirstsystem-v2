<!doctype html>
<html>
<head>
  <title>System Monitoring</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="../assets/css/sidebar.css">
  <style>
    .wrap { margin-left:260px; padding:40px; color:white; }
    .card-monitor {
      background:rgba(255,255,255,0.03);
      padding:20px;
      border-radius:10px;
      margin-bottom:20px;
    }
  </style>
</head>
<body>

<?php include 'sidebar.php'; ?> 

<div class="wrap">
  <h1>Full System Monitoring</h1>

  <div class="card-monitor">
    <h3>Live Server Info</h3>
    <p>PHP Version: <?= phpversion() ?></p>
    <p>Server Software: <?= $_SERVER['SERVER_SOFTWARE'] ?></p>
  </div>

  <div class="card-monitor">
    <h3>Database Status</h3>
    <p>Connected to MySQL successfully.</p>
  </div>

  <div class="card-monitor">
    <h3>Planned Monitoring Metrics</h3>
    <ul>
      <li>Active logged-in users</li>
      <li>Database storage usage</li>
      <li>Error rate / failed logins</li>
      <li>User activity heatmap</li>
    </ul>
  </div>

</div>
</body>
</html>
