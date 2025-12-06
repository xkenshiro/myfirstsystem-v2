<?php
// index.php
require_once 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>ASCOT — Login</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <main class="centered">
    <section class="card hero">
      <h1>Welcome to ASCOT BSIT Enrollment System</h1>
      <p class="muted">Choose your role to continue</p>

      <div class="roles">
        <a class="role" href="student_login.php">
          <div class="icon">🎓</div>
          <div class="label">Student</div>
        </a>

        <a class="role" href="faculty_login.php">
          <div class="icon">👩‍🏫</div>
          <div class="label">Faculty</div>
        </a>

        <a class="role" href="admin_login.php">
          <div class="icon">🛠️</div>
          <div class="label">Admin</div>
        </a>

      </div>

      <p class="muted small">Students — <a href="student_register.php">Register here</a></p>
    </section>
  </main>

  <script src="/assets/js/script.js"></script>
</body>
</html>
