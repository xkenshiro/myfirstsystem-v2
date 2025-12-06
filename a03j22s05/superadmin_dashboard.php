<?php
// superadmin/superadmin_dashboard.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Superadmin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="../assets/css/sidebar.css">
  <style>
    body { display: flex; }
    .sidebar {
      width: 260px;
      background: rgba(255,255,255,0.03);
      border-right: 1px solid rgba(255,255,255,0.07);
      padding: 20px;
      height: 100vh;
      position: fixed;
    }
    .sidebar h2 {
      margin-top:0;
      font-size:22px;
      margin-bottom:20px;
    }
    .nav-item {
      display:block;
      padding:12px;
      margin:6px 0;
      border-radius:10px;
      text-decoration:none;
      color:#dfeefe;
      background: rgba(255,255,255,0.03);
      border: 1px solid transparent;
      transition: .2s;
    }
    .nav-item:hover {
      background: rgba(255,255,255,0.07);
    }
    .content {
      margin-left:260px;
      padding:40px;
      width:100%;
    }
    h1 { font-size:28px; }
  </style>
</head>
<body>

<?php include 'sidebar.php'; ?> 

<div class="content">
  <h1>Welcome to the Superadmin Dashboard</h1>
  <p>Select a section on the left to begin.</p>
</div>

</body>
</html>
