<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: ../student_login.php'); exit;
}
$student_id = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare("
  SELECT cs.day_of_week, cs.start_time, cs.end_time, cs.room, sub.code, sub.title, f.full_name AS professor, b.block_name, y.year_level
  FROM student_enrollments se
  JOIN faculty_subjects fs ON fs.subject_id = se.subject_id
  LEFT JOIN class_schedules cs ON cs.faculty_subject_id = fs.id
  LEFT JOIN subjects sub ON fs.subject_id = sub.subject_id
  LEFT JOIN faculty f ON fs.faculty_id = f.id
  LEFT JOIN blocks b ON fs.block_id = b.block_id
  LEFT JOIN year_levels y ON fs.year_id = y.year_id
  WHERE se.student_id = ?
  ORDER BY FIELD(cs.day_of_week,'Mon','Tue','Wed','Thu','Fri','Sat'), cs.start_time
");
$stmt->execute([$student_id]);
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Class Schedules</title>
  <link rel="stylesheet" href="../assets/css/student_style.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>
  <main class="student-main">
    <h1>Your Class Schedules</h1>
    <?php if (empty($schedules)): ?>
      <p>No schedules found.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Code</th><th>Title</th><th>Professor</th><th>Day</th><th>Time</th><th>Block</th><th>Room</th></tr></thead>
        <tbody>
        <?php foreach ($schedules as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['code']) ?></td>
            <td><?= htmlspecialchars($s['title']) ?></td>
            <td><?= htmlspecialchars($s['professor']) ?></td>
            <td><?= htmlspecialchars($s['day_of_week']) ?></td>
            <td><?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?></td>
            <td><?= htmlspecialchars($s['block_name']) ?> (Y<?= htmlspecialchars($s['year_level']) ?>)</td>
            <td><?= htmlspecialchars($s['room']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
<script src="../assets/js/student_script.js"></script>
</body>
</html>
