<?php
// register.php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: bregister.html');
    exit;
}

$full_name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$full_name || !$email || !$password) {
    $_SESSION['error'] = 'Please fill all required fields.';
    header('Location: bregister.html');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Invalid email address.';
    header('Location: bregister.html');
    exit;
}

// Check existing user
$stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    $_SESSION['error'] = 'Email already registered.';
    header('Location: bregister.html');
    exit;
}
$stmt->close();

// Create user
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $full_name, $email, $password_hash);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    $_SESSION['success'] = 'Registration successful. Please login.';
    header('Location: blogin.html');
} else {
    $_SESSION['error'] = 'Registration failed. Try again.';
    header('Location: bregister.html');
}
exit;
