<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: ../student_login.php'); exit;
}
$student_id = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare("
  SELECT sub.code, sub.title, sub.units, f.full_name AS professor, g.grade, g.remarks
  FROM grades g
  JOIN faculty_subjects fs ON g.faculty_subject_id = fs.id
  JOIN subjects sub ON fs.subject_id = sub.subject_id
  LEFT JOIN faculty f ON fs.faculty_id = f.id
  WHERE g.student_id = ?
  ORDER BY sub.code
");
$stmt->execute([$student_id]);
$grades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Grades</title>
  <link rel="stylesheet" href="../assets/css/student_style.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>
  <main class="student-main">
    <h1>Your Grades</h1>
    <?php if (empty($grades)): ?>
      <p>No grades posted yet.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Code</th><th>Title</th><th>Units</th><th>Professor</th><th>Grade</th><th>Remarks</th></tr></thead>
        <tbody>
        <?php foreach ($grades as $g): ?>
          <tr>
            <td><?= htmlspecialchars($g['code']) ?></td>
            <td><?= htmlspecialchars($g['title']) ?></td>
            <td><?= htmlspecialchars($g['units']) ?></td>
            <td><?= htmlspecialchars($g['professor']) ?></td>
            <td><?= htmlspecialchars($g['grade']) ?></td>
            <td><?= htmlspecialchars($g['remarks']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
<script src="../assets/js/student_script.js"></script>
</body>
</html>
