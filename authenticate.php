<?php
// authenticate.php
require_once 'config.php';

function respond_and_exit($msg, $redirect = null) {
    // Simple error flash: store in session and redirect back
    $_SESSION['flash'] = $msg;
    if ($redirect) {
        header("Location: $redirect");
        exit;
    } else {
        echo htmlspecialchars($msg);
        exit;
    }
}

$action = $_POST['action'] ?? '';

if ($action === 'register_student') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        respond_and_exit('Please fill all fields.', 'student_register.php');
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM students WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        respond_and_exit('Email already registered.', 'student_register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO students (full_name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hash]);

    $_SESSION['user'] = [
        'role' => 'student',
        'id' => $pdo->lastInsertId(),
        'email' => $email,
        'full_name' => $name
    ];

    header("Location: student_dashboard.php");
    exit;
}

// Generic login function to avoid repetition
function try_login(PDO $pdo, string $table, string $email, string $password) {
    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user) return false;
    if (!password_verify($password, $user['password'])) return false;
    return $user;
}

if ($action === 'login_student' || $action === 'login_faculty' || $action === 'login_admin') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) respond_and_exit('Email and password required.', 'index.php');

    if ($action === 'login_student') {
        $user = try_login($pdo, 'students', $email, $password);
        $role = 'student';
        $redirect = 'student/student_dashboard.php';
    } elseif ($action === 'login_faculty') {
        $user = try_login($pdo, 'faculty', $email, $password);
        $role = 'faculty';
        $redirect = 'faculty/faculty_dashboard.php';
    } else {
        $user = try_login($pdo, 'admins', $email, $password);
        $role = 'admin';
        $redirect = 'admin/admin_dashboard.php';
    }

    if (!$user) {
        respond_and_exit('Invalid credentials.', null);
    }

    // Set session
    $_SESSION['user'] = [
        'role' => $role,
        'id' => $user['id'],
        'email' => $user['email'],
        'full_name' => $user['full_name'] ?? ($user['email'])
    ];

    header("Location: $redirect");
    exit;
}

respond_and_exit('Invalid request.');
