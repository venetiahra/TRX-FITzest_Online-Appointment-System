<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$date = $_POST['date'];
$time = $_POST['time'];
$service = $_POST['service'];
$message = $_POST['message'] ?? '';

$sql = "INSERT INTO appointments (user_id, appointment_date, appointment_time, service, message) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $user_id, $date, $time, $service, $message);
$stmt->execute();

$appointment_id = $stmt->insert_id;

$sql_user = "SELECT email FROM users WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$email = $user['email'];

include "email/send_confirmation.php";

header("Location: dashboard.php?success=1");
exit();
?>