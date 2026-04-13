<?php
session_start();
include 'config/database.php';

// Only logged-in users can book
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// Collect POST data
$user_id       = $_SESSION['user_id'];
$date          = $_POST['date'] ?? '';
$time          = $_POST['time'] ?? '';
$training_type = $_POST['training_type'] ?? '';
$goal          = $_POST['goal'] ?? '';
$client_email  = $_POST['client_email'] ?? '';

// Validate required fields
if (!$date || !$time || !$training_type || !$client_email) {
    die('All fields except goal are required.');
}

// Save to database (store date + time separately since your admin uses both)
$stmt = $conn->prepare("
    INSERT INTO training_sessions 
    (user_id, training_date, training_time, training_type, goal, email, status) 
    VALUES (?, ?, ?, ?, ?, ?, 'pending')
");

$stmt->bind_param("isssss", $user_id, $date, $time, $training_type, $goal, $client_email);
$stmt->execute();
$stmt->close();

// Redirect (no email yet)
header("Location: dashboard.php?booked=1");
exit();