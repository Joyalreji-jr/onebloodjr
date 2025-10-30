<?php
// search_donors.php
require_once 'db.php';

$blood_group = trim($_GET['blood_group'] ?? '');
$city = trim($_GET['city'] ?? '');
$limit = intval($_GET['limit'] ?? 50);

$sql = "SELECT id, first_name, last_name, blood_group, city, contact_number, next_eligible_date FROM donors WHERE 1=1";
$params = [];
$types = '';

if ($blood_group !== '') {
    $sql .= " AND blood_group = ?";
    $params[] = $blood_group;
    $types .= 's';
}
if ($city !== '') {
    $sql .= " AND city LIKE ?";
    $params[] = '%' . $city . '%';
    $types .= 's';
}
$sql .= " ORDER BY next_eligible_date IS NULL, next_eligible_date ASC, created_at DESC LIMIT ?";
$params[] = $limit;
$types .= 'i';

$stmt = $mysqli->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
} else {
    // only limit param
    $stmt->bind_param('i', $limit);
}
$stmt->execute();
$res = $stmt->get_result();

echo "<h3>Search results</h3>";
if ($res->num_rows === 0) {
    echo "<p>No donors found.</p>";
} else {
    echo "<ul>";
    while ($row = $res->fetch_assoc()) {
        $name = htmlspecialchars($row['first_name'] . ' ' . $row['last_name']);
        $bg = htmlspecialchars($row['blood_group']);
        $city = htmlspecialchars($row['city']);
        $contact = htmlspecialchars($row['contact_number']);
        $next = $row['next_eligible_date'] ? date('F j, Y', strtotime($row['next_eligible_date'])) : 'Unknown';
        echo "<li><strong>{$name}</strong> — {$bg} — {$city} — Contact: {$contact} — Next eligible: {$next}</li>";
    }
    echo "</ul>";
}
