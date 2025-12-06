<?php
// student_register.php
require_once 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Student Registration</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <main class="centered">
    <section class="card">
      <h2>Student Registration</h2>
      <form method="POST" action="authenticate.php" id="registerForm">
        <input type="hidden" name="action" value="register_student">
        <label>
          Full name
          <input required name="full_name" type="text" maxlength="150">
        </label>

        <label>
          Email
          <input required name="email" type="email" maxlength="150">
        </label>

        <label>
          Password
          <input required name="password" type="password" minlength="6">
        </label>

        <div class="form-row">
          <button type="submit" class="btn">Create account</button>
          <a class="btn ghost" href="student_login.php">Back to Login</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
