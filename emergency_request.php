<?php
// emergency_request.php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: bemergency.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$blood_group = trim($_POST['blood_group'] ?? $_POST['bloodGroup'] ?? '');
$city = trim($_POST['city'] ?? '');
$location = trim($_POST['location'] ?? '');
$details = trim($_POST['details'] ?? '');

if (!$name || !$contact || !$blood_group) {
    $_SESSION['error'] = 'Name, contact and blood group are required.';
    header('Location: bemergency.html');
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO emergencies (requester_name, contact_number, blood_group, city, location, details) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param('ssssss', $name, $contact, $blood_group, $city, $location, $details);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    echo "<!doctype html><html><head><meta charset='utf-8'><title>Emergency Submitted</title></head><body>";
    echo "<h2>Emergency request submitted</h2>";
    echo "<p>We will try to contact donors matching the blood group in your area soon.</p>";
    echo "<p><a href='blindex.html'>Back to Home</a></p>";
    echo "</body></html>";
} else {
    $_SESSION['error'] = 'Failed to submit emergency. Try again.';
    header('Location: bemergency.html');
}
