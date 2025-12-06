<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: ../student_login.php'); exit;
}
$student_id = (int)$_SESSION['user']['id'];
$form_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$gf = $pdo->prepare("SELECT gf.*, s.full_name, b.block_name FROM green_forms gf JOIN students s ON gf.student_id = s.id LEFT JOIN blocks b ON gf.block_id = b.block_id WHERE gf.form_id = ? AND gf.student_id = ?");
$gf->execute([$form_id, $student_id]);
$form = $gf->fetch(PDO::FETCH_ASSOC);
if (!$form) { echo "Form not found."; exit; }

// subjects
$subs = $pdo->prepare("
  SELECT gfs.*, sub.code, sub.title, f.full_name AS professor, cs.day_of_week, cs.start_time, cs.end_time, cs.room
  FROM green_form_subjects gfs
  JOIN subjects sub ON gfs.subject_id = sub.subject_id
  LEFT JOIN faculty f ON gfs.faculty_id = f.id
  LEFT JOIN class_schedules cs ON gfs.schedule_id = cs.schedule_id
  WHERE gfs.form_id = ?
");
$subs->execute([$form_id]);
$subjects = $subs->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Green Form #<?= (int)$form['form_id'] ?></title>
  <style>
    body{font-family:Arial; color:#111}
    .container{max-width:800px;margin:20px auto;padding:20px;border:1px solid #ddd}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border:1px solid #ccc;text-align:left}
    h2{margin:8px 0}
    .print{margin-top:12px}
  </style>
</head>
<body>
  <div class="container">
    <h2>Green Form — <?= htmlspecialchars($form['academic_year']) ?></h2>
    <p><strong>Student:</strong> <?= htmlspecialchars($form['full_name']) ?></p>
    <p><strong>Year & Block:</strong> <?= (int)$form['year_level'] ?> - <?= htmlspecialchars($form['block_name']) ?></p>
    <p><strong>Generated:</strong> <?= htmlspecialchars($form['generated_at']) ?></p>

    <h3>Enrolled Subjects</h3>
    <table>
      <thead><tr><th>Code</th><th>Title</th><th>Professor</th><th>Schedule</th><th>Room</th></tr></thead>
      <tbody>
        <?php foreach ($subjects as $sub): ?>
        <tr>
          <td><?= htmlspecialchars($sub['code']) ?></td>
          <td><?= htmlspecialchars($sub['title']) ?></td>
          <td><?= htmlspecialchars($sub['professor']) ?></td>
          <td><?= htmlspecialchars($sub['day_of_week']) ?> <?= htmlspecialchars($sub['start_time']) ?>-<?= htmlspecialchars($sub['end_time']) ?></td>
          <td><?= htmlspecialchars($sub['room'] ?? 'TBA') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="print">
      <button onclick="window.print()">Print Green Form</button>
    </div>
  </div>
</body>
</html>
