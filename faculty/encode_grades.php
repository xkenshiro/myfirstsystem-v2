<?php
require_once __DIR__ . '/../config.php'; 

// Check if logged in as faculty
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'faculty') {
    header('Location: ../login.php'); exit;
}

$faculty_id = $_SESSION['user']['id'];
$subject_id = $_GET['subject_id'] ?? 0;
$block_id   = $_GET['block_id'] ?? 0;
$message    = '';

// =========================================================
// SCENARIO 1: SAVE GRADES (Only happens if ID exists and Form submitted)
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $subject_id && $block_id) {
    if (isset($_POST['grades']) && is_array($_POST['grades'])) {
        $updateStmt = $pdo->prepare("UPDATE student_enrollments SET grade = ? WHERE student_id = ? AND subject_id = ?");
        
        foreach ($_POST['grades'] as $s_id => $grade_value) {
            $updateStmt->execute([$grade_value, $s_id, $subject_id]);
        }
        $message = "Grades updated successfully!";
    }
}

// =========================================================
// SCENARIO 2: FETCH DATA
// =========================================================
$classInfo = null;
$students = [];
$my_classes = [];

if ($subject_id && $block_id) {
    // --- MODE A: IDs are present, fetch the SPECIFIC class and students ---
    
    // 1. Get Class Header Info
    $classStmt = $pdo->prepare("
        SELECT s.code, s.title, b.block_name 
        FROM subjects s
        JOIN blocks b ON b.block_id = ?
        WHERE s.subject_id = ?
    ");
    $classStmt->execute([$block_id, $subject_id]);
    $classInfo = $classStmt->fetch(PDO::FETCH_ASSOC);

    // 2. Get Students
    $gradeQuery = "
        SELECT s.id, s.full_name, se.grade
        FROM student_enrollments se
        JOIN students s ON se.student_id = s.id
        JOIN green_forms gf ON s.id = gf.student_id
        WHERE se.subject_id = ? 
        AND gf.block_id = ?
        ORDER BY s.full_name ASC
    ";
    $stmt = $pdo->prepare($gradeQuery);
    $stmt->execute([$subject_id, $block_id]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    // --- MODE B: No IDs present, fetch ALL classes for this professor ---
    
    $query = "
        SELECT fs.subject_id, fs.block_id, s.code, s.title, b.block_name 
        FROM faculty_subjects fs
        JOIN subjects s ON fs.subject_id = s.subject_id
        JOIN blocks b ON fs.block_id = b.block_id
        WHERE fs.faculty_id = ?
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$faculty_id]);
    $my_classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/faculty_style.css">
    <title>Encode Grades</title>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <br><br>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if (!$subject_id || !$block_id): ?>
            
            <h1>Select a Class to Grade</h1>
            <p>Please choose a subject/block from your load to start encoding grades.</p>
            <br>
            
            <?php if (count($my_classes) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Description</th>
                            <th>Block</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($my_classes as $cls): ?>
                        <tr>
                            <td><?= htmlspecialchars($cls['code']) ?></td>
                            <td><?= htmlspecialchars($cls['title']) ?></td>
                            <td><?= htmlspecialchars($cls['block_name']) ?></td>
                            <td>
                                <a href="?subject_id=<?= $cls['subject_id'] ?>&block_id=<?= $cls['block_id'] ?>" 
                                   class="add-btn">
                                   Encode Grades
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You do not have any classes assigned yet.</p>
            <?php endif; ?>

        <?php else: ?>

            <?php if ($classInfo): ?>
                <a href="encode_grades.php" style="text-decoration:none; color: #666; font-size:14px;">
                    &larr; Select a different class
                </a>

                <h1 style="margin-top:10px;">
                    Grading: <?= htmlspecialchars($classInfo['code']) ?> 
                    <span style="font-size: 0.6em; color: #666;">(<?= htmlspecialchars($classInfo['block_name']) ?>)</span>
                </h1>
                <p><?= htmlspecialchars($classInfo['title']) ?></p>
                <br>
                
                <form method="POST">
                    <table>
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th style="width: 150px;">Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($students) > 0): ?>
                                <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['full_name']) ?></td>
                                    <td>
                                        <input type="text" 
                                               name="grades[<?= $student['id'] ?>]" 
                                               value="<?= htmlspecialchars($student['grade'] ?? '') ?>" 
                                               placeholder="Enter Grade">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="2" style="text-align:center; padding: 20px;">No students enrolled in this block yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php if (count($students) > 0): ?>
                        <div style="margin-top: 20px; text-align: right;">
                            <button type="submit" class="add-btn">Save Grades</button>
                        </div>
                    <?php endif; ?>
                </form>
            <?php else: ?>
                <div class="alert alert-error">Class not found. <a href="faculty_grading.php">Go back</a></div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</body>
</html>