<?php
// login.php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: blogin.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    $_SESSION['error'] = 'Please enter email and password.';
    header('Location: blogin.html');
    exit;
}

$stmt = $mysqli->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($id, $full_name, $password_hash);
if ($stmt->fetch()) {
    if (password_verify($password, $password_hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $full_name;
        $stmt->close();
        header('Location: blindex.html'); // change to a dashboard if you have one
        exit;
    }
}
$stmt->close();
$_SESSION['error'] = 'Invalid credentials.';
header('Location: blogin.html');
exit;
