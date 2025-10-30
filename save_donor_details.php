<?php
// save_donor_details.php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: donor-registration.html');
    exit;
}

// Collect fields (tolerant if some are missing)
$first_name = trim($_POST['firstName'] ?? '');
$last_name = trim($_POST['lastName'] ?? '');
$dob = $_POST['dob'] ?? null;
$gender = $_POST['gender'] ?? null;
$blood_group = trim($_POST['blood_group'] ?? $_POST['bloodGroup'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$contact_number = trim(($_POST['contactNumber'] ?? $_POST['contact'] ?? ''));
$last_donation_date = trim($_POST['lastDonationDate'] ?? '');

if (!$first_name || !$contact_number || !$blood_group) {
    $_SESSION['error'] = 'Please fill required fields (name, contact, blood group).';
    header('Location: donor-registration.html');
    exit;
}

// Validate dates
$last_date_db = null;
if ($last_donation_date) {
    $d = DateTime::createFromFormat('Y-m-d', $last_donation_date);
    if (!$d) {
        $_SESSION['error'] = 'Invalid last donation date format.';
        header('Location: donor-registration.html');
        exit;
    }
    $last_date_db = $d->format('Y-m-d');
    // next eligible date = +90 days
    $d->modify('+90 days');
    $next_date_db = $d->format('Y-m-d');
} else {
    $last_date_db = null;
    $next_date_db = null;
}

// prevent duplicate by same contact number
$stmt = $mysqli->prepare("SELECT id FROM donors WHERE contact_number = ? LIMIT 1");
$stmt->bind_param('s', $contact_number);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    // if duplicate exists, we still can update or inform user. Here we choose to insert a new record but you can change.
    // We'll proceed to insert to keep all records. Optionally update existing record.
}
$stmt->close();

$stmt = $mysqli->prepare("INSERT INTO donors (first_name, last_name, dob, gender, blood_group, address, city, contact_number, last_donation_date, next_eligible_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('ssssssssss', $first_name, $last_name, $dob, $gender, $blood_group, $address, $city, $contact_number, $last_date_db, $next_date_db);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    // Show a friendly HTML page with next date info
    header('Content-Type: text/html; charset=utf-8');
    echo "<!doctype html><html><head><meta charset='utf-8'><title>Registered</title></head><body>";
    echo "<h2>Thank you, " . htmlspecialchars($first_name) . "!</h2>";
    if ($next_date_db) {
        echo "<p>Your next eligible donation date is: <strong>" . htmlspecialchars(date('F j, Y', strtotime($next_date_db))) . "</strong></p>";
    } else {
        echo "<p>Thanks for registering. We will contact you when needed.</p>";
    }
    echo "<p><a href='blindex.html'>Back to Home</a></p></body></html>";
    exit;
} else {
    $_SESSION['error'] = 'Failed to save. Please try again.';
    header('Location: donor-registration.html');
    exit;
}
