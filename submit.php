<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); exit;
}

// simple trim + basic validation
$name = trim($_POST['name'] ?? '');
$roll = trim($_POST['roll'] ?? '');
$dob = trim($_POST['dob'] ?? '');
$hobby = trim($_POST['hobby'] ?? '');

if ($name === '' || $roll === '' || $dob === '' || $hobby === '') {
    die('All fields required. <a href="index.html">Back</a>');
}

// Basic DOB format check
$date_ok = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob);
if (!$date_ok) {
    die('DOB format invalid. Use YYYY-MM-DD. <a href="index.html">Back</a>');
}

// insert using prepared statement
$stmt = $mysqli->prepare("INSERT INTO students (name, roll, dob, hobby) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $roll, $dob, $hobby);
if ($stmt->execute()) {
    echo "Saved. <a href='index.html'>Add another</a> | <a href='view.php'>View table</a>";
} else {
    echo "DB insert error: " . htmlspecialchars($stmt->error);
}
$stmt->close();
$mysqli->close();
