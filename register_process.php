<?php
session_start();
include "config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $username = trim($_POST['username'] ?? '');   
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        header("Location: register.php?error=Email already taken");
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    if ($username !== '') {
        $stmt = $conn->prepare("INSERT INTO users (name, username, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $username, $email, $hashed);
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed);
    }

    if ($stmt->execute()) {
        header("Location: login.php?success=Account created successfully! Please login.");
    } else {
        header("Location: register.php?error=Registration failed. Please try again.");
    }
    exit();
}
header("Location: register.php");
?>