<?php
// create_seed.php
require_once 'config.php';

$users = [
    ['table' => 'students', 'full_name' => 'Test Student', 'email' => 'student@example.com', 'password' => 'student123'],
    ['table' => 'faculty',  'full_name' => 'Prof. Example', 'email' => 'faculty@example.com', 'password' => 'faculty123', 'department' => 'Math'],
    ['table' => 'admins',   'full_name' => 'Site Admin', 'email' => 'admin@example.com', 'password' => 'admin123', 'role' => 'admin'],
];

foreach ($users as $u) {
    $hash = password_hash($u['password'], PASSWORD_DEFAULT);
    if ($u['table'] === 'students') {
        $stmt = $pdo->prepare("INSERT IGNORE INTO students (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$u['full_name'], $u['email'], $hash]);
    } elseif ($u['table'] === 'faculty') {
        $stmt = $pdo->prepare("INSERT IGNORE INTO faculty (full_name, email, password, department) VALUES (?, ?, ?, ?)");
        $stmt->execute([$u['full_name'], $u['email'], $hash, $u['department'] ?? null]);
    } else {
        $stmt = $pdo->prepare("INSERT IGNORE INTO admins (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$u['full_name'], $u['email'], $hash, $u['role'] ?? 'admin']);
    }
}
echo "Seed complete. Example accounts inserted (if not existing).";
