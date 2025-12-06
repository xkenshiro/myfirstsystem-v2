<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: ../student_login.php'); exit;
}
$student = $_SESSION['user'];
$student_id = (int)$student['id'];

// profile completeness check
$stmt = $pdo->prepare("SELECT birthdate, contact_number, address FROM student_profiles WHERE student_id = ?");
$stmt->execute([$student_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
$profile_complete = $profile && !empty($profile['birthdate']) && !empty($profile['contact_number']) && !empty($profile['address']);

$ays = $pdo->query("SELECT * FROM academic_years ORDER BY ay_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$years = $pdo->query("SELECT * FROM year_levels ORDER BY year_level")->fetchAll(PDO::FETCH_ASSOC);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $profile_complete) {
    $academic_year = trim($_POST['academic_year'] ?? '');
    $year_level = (int)($_POST['year_level'] ?? 0);
    $block_id = (int)($_POST['block_id'] ?? 0);

    // capacity check: count enrolled students in block (using faculty_subjects -> student_enrollments)
    $capStmt = $pdo->prepare("SELECT capacity FROM blocks WHERE block_id = ?");
    $capStmt->execute([$block_id]);
    $capRow = $capStmt->fetch(PDO::FETCH_ASSOC);
    $capacity = $capRow ? (int)$capRow['capacity'] : 0;

    $countStmt = $pdo->prepare("
      SELECT COUNT(DISTINCT se.student_id) FROM student_enrollments se
      JOIN faculty_subjects fs ON se.subject_id = fs.subject_id
      WHERE fs.block_id = ?
    ");
    $countStmt->execute([$block_id]);
    $current = (int)$countStmt->fetchColumn();

    if ($capacity > 0 && $current >= $capacity) {
        $msg = "Selected block is full. Please choose another block.";
    } else {
        // enroll student into all subjects assigned to year+block
        $fsStmt = $pdo->prepare("SELECT subject_id FROM faculty_subjects WHERE year_id = ? AND block_id = ?");
        $fsStmt->execute([$year_level, $block_id]);
        $subs = $fsStmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($subs)) {
            $msg = "No subjects assigned to this block/year yet.";
        } else {
            $pdo->beginTransaction();
            try {
                foreach ($subs as $s) {
                    // avoid duplicates
                    $check = $pdo->prepare("SELECT COUNT(*) FROM student_enrollments WHERE student_id = ? AND subject_id = ?");
                    $check->execute([$student_id, $s['subject_id']]);
                    if ((int)$check->fetchColumn() === 0) {
                        $ins = $pdo->prepare("INSERT INTO student_enrollments (student_id, subject_id) VALUES (?, ?)");
                        $ins->execute([$student_id, $s['subject_id']]);
                    }
                }
                // green form
                $gf = $pdo->prepare("INSERT INTO green_forms (student_id, academic_year, year_level, block_id) VALUES (?, ?, ?, ?)");
                $gf->execute([$student_id, $academic_year, $year_level, $block_id]);
                $form_id = $pdo->lastInsertId();

                // add green_form_subjects
                $gfs = $pdo->prepare("INSERT INTO green_form_subjects (form_id, subject_id, faculty_id) VALUES (?, ?, ?)");
                foreach ($subs as $s) {
                    // find assigned faculty for subject in that block+year
                    $f = $pdo->prepare("SELECT faculty_id FROM faculty_subjects WHERE subject_id = ? AND year_id = ? AND block_id = ? LIMIT 1");
                    $f->execute([$s['subject_id'], $year_level, $block_id]);
                    $frow = $f->fetch(PDO::FETCH_ASSOC);
                    $faculty_id = $frow ? (int)$frow['faculty_id'] : null;
                    $gfs->execute([$form_id, $s['subject_id'], $faculty_id]);
                }
                $pdo->commit();
                $msg = "Enrollment successful — green form created.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $msg = "Enrollment failed: " . $e->getMessage();
            }
        }
    }
}

// blocks fetched via AJAX; page includes JS to call ../api_get_blocks.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Enrollment</title>
  <link rel="stylesheet" href="../assets/css/student_style.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <main class="student-main">
    <h1>Enrollment</h1>

    <?php if (!$profile_complete): ?>
      <div class="warning">Critical information missing — <a href="settings.php">complete your profile first</a></div>
    <?php endif; ?>

    <?php if ($msg): ?><div class="note"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

    <form method="post" id="enrollForm">
      <label>Academic Year
        <select name="academic_year" required>
          <?php foreach ($ays as $ay): ?>
            <option value="<?= htmlspecialchars($ay['label']) ?>"><?= htmlspecialchars($ay['label']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Year level
        <select name="year_level" id="year_level" required>
          <option value="">-- choose --</option>
          <?php foreach ($years as $yr): ?>
            <option value="<?= (int)$yr['year_level'] ?>"><?= (int)$yr['year_level'] ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Block
        <select name="block_id" id="block_select" required>
          <option value="">Select a year first</option>
        </select>
      </label>

      <div style="margin-top:12px;">
        <button class="btn" <?= $profile_complete ? '' : 'disabled' ?>>Enroll</button>
      </div>
    </form>
  </main>

  <script src="../assets/js/student_script.js"></script>
  <script>
  document.getElementById('year_level').addEventListener('change', function(){
    const year = this.value;
    const blockSelect = document.getElementById('block_select');
    blockSelect.innerHTML = '<option>Loading…</option>';
    fetch('api_get_blocks.php?year=' + encodeURIComponent(year))
      .then(r => r.json())
      .then(data => {
        blockSelect.innerHTML = '';
        if (!data.length) {
          blockSelect.innerHTML = '<option value="">No blocks for this year</option>';
          return;
        }
        data.forEach(b => {
          const opt = document.createElement('option');
          opt.value = b.block_id;
          opt.textContent = b.block_name + ' (capacity ' + b.capacity + ')';
          blockSelect.appendChild(opt);
        });
      })
      .catch(() => { blockSelect.innerHTML = '<option value="">Error loading blocks</option>'; });
  });
  </script>
</body>
</html>
