<?php
// Adjust this path to point to your config.php
require_once __DIR__ . '/../config.php'; 

$message = '';
$msg_type = ''; // To determine if it is green (success) or red (error)

// 1. Handle Delete Request (Action: Remove Assignment)
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    
    // Prepare delete statement using the primary key 'fs_id'
    $del = $pdo->prepare("DELETE FROM faculty_subjects WHERE faculty_id = ?");
    
    if ($del->execute([$id_to_delete])) {
        $message = "Assignment removed successfully.";
        $msg_type = "alert-success";
    } else {
        $message = "Error removing assignment.";
        $msg_type = "alert-error";
    }
}

// 2. Handle Form Submission (Action: Add Assignment)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = $_POST['subject_id'];
    $faculty_id = $_POST['faculty_id'];
    $block_id   = $_POST['block_id'];
    $year_id    = $_POST['year_id']; 

    // Check if assignment already exists
    $check = $pdo->prepare("SELECT * FROM faculty_subjects WHERE subject_id=? AND block_id=?");
    $check->execute([$subject_id, $block_id]);

    if($check->rowCount() > 0){
        $message = "Error: This subject is already assigned to this block!";
        $msg_type = "alert-error";
    } else {
        // Insert the link
        $stmt = $pdo->prepare("INSERT INTO faculty_subjects (subject_id, faculty_id, block_id, year_id) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$subject_id, $faculty_id, $block_id, $year_id])) {
            $message = "Success! Subject assigned to Block and Faculty.";
            $msg_type = "alert-success";
        } else {
            $message = "Database error: " . implode(" ", $stmt->errorInfo());
            $msg_type = "alert-error";
        }
    }
}

// 3. Fetch Data for Dropdowns
$subjects = $pdo->query("SELECT * FROM subjects")->fetchAll(PDO::FETCH_ASSOC);
$faculty  = $pdo->query("SELECT * FROM faculty")->fetchAll(PDO::FETCH_ASSOC);
$blocks   = $pdo->query("SELECT * FROM blocks")->fetchAll(PDO::FETCH_ASSOC);
$years    = $pdo->query("SELECT * FROM year_levels")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/admin_style.css">
    <link rel="stylesheet" href="../assets/css/admin_assign.css">
    <title>Assign Subjects</title>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="admin-assign-container">
        <h1>Admin: Assign Subject to Block</h1>
        
        <?php if($message): ?>
            <div class="alert <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Select Year Level:</label>
            <select name="year_id" required>
                <option value="">-- Select Year --</option>
                <?php foreach($years as $y): ?>
                    <option value="<?= $y['year_level'] ?>"><?= $y['year_level'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Select Block:</label>
            <select name="block_id" required>
                <option value="">-- Select Block --</option>
                <?php foreach($blocks as $b): ?>
                    <option value="<?= $b['block_id'] ?>"><?= htmlspecialchars($b['block_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Select Subject:</label>
            <select name="subject_id" required>
                <option value="">-- Select Subject --</option>
                <?php foreach($subjects as $s): 
                    $code = $s['subject_code'] ?? $s['code'] ?? $s['name'] ?? 'No Code';
                    $desc = $s['subject_description'] ?? $s['description'] ?? '';
                ?>
                    <option value="<?= $s['subject_id'] ?>"><?= htmlspecialchars($code . " - " . $desc) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Select Faculty (Professor):</label>
            <select name="faculty_id" required>
                <option value="">-- Select Faculty --</option>
                <?php foreach($faculty as $f): 
                     $name = $f['full_name'] ?? 'Unknown Name';
                     $fid = $f['id'] ?? $f['faculty_id']; 
                ?>
                    <option value="<?= $fid ?>"><?= htmlspecialchars($name) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="add-btn">Assign Subject</button>
        </form>

        <br style="clear:both;">

        <h3>Current Assignments</h3>
        <table>
            <thead>
                <tr>
                    <th>Block</th>
                    <th>Subject Code</th>
                    <th>Description</th>
                    <th>Faculty</th>
                    <th style="width: 100px;">Action</th> </tr>
            </thead>
            <tbody>
                <?php
                // We fetch 'fs_id' specifically so we can use it for deletion
                $view = $pdo->query("
                    SELECT fs.faculty_id, b.block_name, s.*, f.full_name
                    FROM faculty_subjects fs 
                    JOIN blocks b ON fs.block_id = b.block_id
                    JOIN subjects s ON fs.subject_id = s.subject_id
                    JOIN faculty f ON fs.faculty_id = f.id
                    ORDER BY b.block_name
                ");
                
                while($row = $view->fetch(PDO::FETCH_ASSOC)){
                    $display_code = $row['subject_code'] ?? $row['code'] ?? $row['name'] ?? 'N/A';
                    $display_desc = $row['title'] ?? $row['description'] ?? 'N/A';
                    
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['block_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($display_code) . "</td>";
                    echo "<td>" . htmlspecialchars($display_desc) . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    
                    // DELETE BUTTON
                    // Uses the fs_id to delete the specific row
                    // Includes a JavaScript confirmation popup
                    echo "<td>
                            <a href='?delete=" . $row['faculty_id'] . "' 
                               class='btn-delete' 
                               onclick=\"return confirm('Are you sure you want to remove this assignment?');\">
                               Remove
                            </a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>