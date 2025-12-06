<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: ../student_login.php');
    exit;
}
$student = $_SESSION['user'];
$student_id = (int)$student['id'];

// check profile completeness
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE student_id = ?");
$stmt->execute([$student_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
$complete = $profile &&
           !empty($profile['birthdate']) &&
           !empty($profile['contact_number']) &&
           !empty($profile['address']);

// count enrolled subjects
$cnt = $pdo->prepare("SELECT COUNT(*) FROM student_enrollments WHERE student_id = ?");
$cnt->execute([$student_id]);
$enrolledCount = (int)$cnt->fetchColumn();

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="../assets/css/student_style.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <main class="student-main">
    <header>
      <h1>Welcome, <?= htmlspecialchars($student['full_name']) ?></h1>
      <p class="muted">Student Dashboard</p>
    </header>

    <section class="cards">
      <div class="card">
        <h3>Profile</h3>
        <p><?= $complete ? 'Complete' : 'Incomplete' ?></p>
        <?php if (!$complete): ?>
          <p class="alert">Critical information missing — <a href="settings.php">complete your profile first</a></p>
        <?php endif; ?>
      </div>

      <div class="card">
        <h3>Enrolled Subjects</h3>
        <p><?= $enrolledCount ?> enrolled</p>
        <a class="btn" href="enroll.php">Manage Enrollment</a>
      </div>

      <div class="card">
        <h3>Grades</h3>
        <p><a href="grades.php">View Grades</a></p>
      </div>
    </section>

    <section class="panel">
      <h2>Recent Green Forms</h2>
      <?php
      $gfs = $pdo->prepare("SELECT gf.*, b.block_name, gf.academic_year FROM green_forms gf LEFT JOIN blocks b ON gf.block_id = b.block_id WHERE gf.student_id = ? ORDER BY gf.generated_at DESC LIMIT 5");
      $gfs->execute([$student_id]);
      $forms = $gfs->fetchAll(PDO::FETCH_ASSOC);
      if (empty($forms)) {
        echo "<p>No green forms yet.</p>";
      } else {
        echo '<table class="table"><thead><tr><th>ID</th><th>AY</th><th>Year</th><th>Block</th><th>Generated</th><th>Action</th></tr></thead><tbody>';
        foreach ($forms as $f) {
          echo '<tr>';
          echo '<td>'.(int)$f['form_id'].'</td>';
          echo '<td>'.htmlspecialchars($f['academic_year']).'</td>';
          echo '<td>'.(int)$f['year_level'].'</td>';
          echo '<td>'.htmlspecialchars($f['block_name']).'</td>';
          echo '<td>'.htmlspecialchars($f['generated_at']).'</td>';
          echo '<td><a class="btn small" href="green_form.php?id='.((int)$f['form_id']).'" target="_blank">View</a></td>';
          echo '</tr>';
        }
        echo '</tbody></table>';
      }
      ?>
    </section>
  </main>

  <script src="../assets/js/student_script.js"></script>
</body>
</html>
