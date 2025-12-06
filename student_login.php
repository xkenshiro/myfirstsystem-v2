<?php
// student_login.php
require_once 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Student Login</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <main class="centered">
    <section class="card">
      <h2>Student Login</h2>
      <form method="POST" action="authenticate.php">
        <input type="hidden" name="action" value="login_student">
        <label>Email<input required name="email" type="email"></label>
        <label>Password<input required name="password" type="password"></label>
        <div class="form-row">
          <button class="btn" type="submit">Login</button>
          <a class="btn ghost" href="student_register.php">Register</a>
        </div>
      </form>
      <p class="muted"><a href="index.php">Back to roles</a></p>
    </section>
  </main>
</body>
</html>
