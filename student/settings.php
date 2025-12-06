<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') {
    header('Location: ../student_login.php'); exit;
}
$student_id = (int)$_SESSION['user']['id'];
$msg = '';

// ensure profile rows exist
$exists = $pdo->prepare("SELECT 1 FROM student_profiles WHERE student_id = ?");
$exists->execute([$student_id]);
if (!$exists->fetchColumn()) {
    $pdo->prepare("INSERT INTO student_profiles (student_id) VALUES (?)")->execute([$student_id]);
}
$exists2 = $pdo->prepare("SELECT 1 FROM student_family_info WHERE student_id = ?");
$exists2->execute([$student_id]);
if (!$exists2->fetchColumn()) {
    $pdo->prepare("INSERT INTO student_family_info (student_id) VALUES (?)")->execute([$student_id]);
}
$exists3 = $pdo->prepare("SELECT 1 FROM student_education_background WHERE student_id = ?");
$exists3->execute([$student_id]);
if (!$exists3->fetchColumn()) {
    $pdo->prepare("INSERT INTO student_education_background (student_id) VALUES (?)")->execute([$student_id]);
}

// handle updates
if (isset($_POST['save_personal'])) {
    $stmt = $pdo->prepare("UPDATE student_profiles SET birthdate=?, contact_number=?, address=?, gender=? WHERE student_id=?");
    $stmt->execute([$_POST['birthdate'] ?: null, $_POST['contact_number'] ?: null, $_POST['address'] ?: null, $_POST['gender'] ?: null, $student_id]);
    $msg = "Personal info saved.";
}

if (isset($_POST['save_family'])) {
    $stmt = $pdo->prepare("UPDATE student_family_info SET father_name=?, mother_name=?, guardian_name=?, emergency_contact=? WHERE student_id=?");
    $stmt->execute([$_POST['father_name'] ?: null, $_POST['mother_name'] ?: null, $_POST['guardian_name'] ?: null, $_POST['emergency_contact'] ?: null, $student_id]);
    $msg = "Family info saved.";
}

if (isset($_POST['save_education'])) {
    $stmt = $pdo->prepare("UPDATE student_education_background SET highschool=?, highschool_address=?, highschool_year=? WHERE student_id=?");
    $stmt->execute([$_POST['highschool'] ?: null, $_POST['highschool_address'] ?: null, $_POST['highschool_year'] ?: null, $student_id]);
    $msg = "Education info saved.";
}

// file upload
if (!empty($_FILES['doc']['name'])) {
    $allowed = ['application/pdf','image/jpeg','image/png'];
    $mime = $_FILES['doc']['type'];
    if (!in_array($mime, $allowed)) {
        $msg = "Only PDF / JPG / PNG allowed.";
    } else {
        $folder = __DIR__ . '/../uploads/students/';
        if (!is_dir($folder)) mkdir($folder, 0775, true);
        $name = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/','_', $_FILES['doc']['name']);
        $dest = $folder . $name;
        if (move_uploaded_file($_FILES['doc']['tmp_name'], $dest)) {
            $ins = $pdo->prepare("INSERT INTO student_documents (student_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
            $ins->execute([$student_id, $name, 'uploads/students/' . $name, $mime]);
            $msg = "Uploaded.";
        } else { $msg = "Upload failed."; }
    }
}

// load current values
$profile = $pdo->prepare("SELECT * FROM student_profiles WHERE student_id = ?");
$profile->execute([$student_id]); $profile = $profile->fetch(PDO::FETCH_ASSOC);
$family = $pdo->prepare("SELECT * FROM student_family_info WHERE student_id = ?");
$family->execute([$student_id]); $family = $family->fetch(PDO::FETCH_ASSOC);
$edu = $pdo->prepare("SELECT * FROM student_education_background WHERE student_id = ?");
$edu->execute([$student_id]); $edu = $edu->fetch(PDO::FETCH_ASSOC);
$docs = $pdo->prepare("SELECT * FROM student_documents WHERE student_id = ? ORDER BY uploaded_at DESC");
$docs->execute([$student_id]); $docs = $docs->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Settings</title><link rel="stylesheet" href="../assets/css/student_style.css"></head>
<body>
  <?php include 'sidebar.php'; ?>
  <main class="student-main">
    <h1>Settings — Profile</h1>
    <?php if ($msg): ?><div class="note"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

    <form method="post" class="panel">
      <h3>Personal Information</h3>
      <label>Birthdate<input type="date" name="birthdate" value="<?= htmlspecialchars($profile['birthdate'] ?? '') ?>"></label>
      <label>Contact Number<input name="contact_number" value="<?= htmlspecialchars($profile['contact_number'] ?? '') ?>"></label>
      <label>Address<textarea name="address"><?= htmlspecialchars($profile['address'] ?? '') ?></textarea></label>
      <label>Gender
        <select name="gender">
          <option value="">-</option>
          <option value="Male" <?= ($profile['gender'] ?? '')==='Male' ? 'selected' : '' ?>>Male</option>
          <option value="Female" <?= ($profile['gender'] ?? '')==='Female' ? 'selected' : '' ?>>Female</option>
          <option value="Other" <?= ($profile['gender'] ?? '')==='Other' ? 'selected' : '' ?>>Other</option>
        </select>
      </label>
      <div><button name="save_personal" class="btn">Save Personal</button></div>
    </form>

    <form method="post" class="panel">
      <h3>Family Information</h3>
      <label>Father<input name="father_name" value="<?= htmlspecialchars($family['father_name'] ?? '') ?>"></label>
      <label>Mother<input name="mother_name" value="<?= htmlspecialchars($family['mother_name'] ?? '') ?>"></label>
      <label>Guardian<input name="guardian_name" value="<?= htmlspecialchars($family['guardian_name'] ?? '') ?>"></label>
      <label>Emergency Contact<input name="emergency_contact" value="<?= htmlspecialchars($family['emergency_contact'] ?? '') ?>"></label>
      <div><button name="save_family" class="btn">Save Family</button></div>
    </form>

    <form method="post" class="panel">
      <h3>Educational Background</h3>
      <label>Highschool<input name="highschool" value="<?= htmlspecialchars($edu['highschool'] ?? '') ?>"></label>
      <label>HS Address<textarea name="highschool_address"><?= htmlspecialchars($edu['highschool_address'] ?? '') ?></textarea></label>
      <label>Year Graduated<input name="highschool_year" value="<?= htmlspecialchars($edu['highschool_year'] ?? '') ?>"></label>
      <div><button name="save_education" class="btn">Save Education</button></div>
    </form>

    <form method="post" enctype="multipart/form-data" class="panel">
      <h3>Upload Document (PDF/JPG/PNG)</h3>
      <input type="file" name="doc" accept=".pdf,.jpg,.jpeg,.png">
      <div><button class="btn">Upload</button></div>
    </form>

    <section>
      <h3>Uploaded Documents</h3>
      <?php if (empty($docs)): ?><p>No documents uploaded.</p><?php else: ?>
        <ul>
        <?php foreach ($docs as $d): ?>
          <li><a href="../<?= htmlspecialchars($d['file_path']) ?>" target="_blank"><?= htmlspecialchars($d['file_name']) ?></a> (<?= htmlspecialchars($d['file_type']) ?>)</li>
        <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </main>
<script src="../assets/js/student_script.js"></script>
</body>
</html>
