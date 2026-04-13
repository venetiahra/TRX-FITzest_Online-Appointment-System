<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

include "config/database.php";

$user_id = $_SESSION['user_id'];
$success = '';
$error   = '';

$stmt = $conn->prepare(
    "SELECT username, name, email, phone, profile_pic
     FROM users
     WHERE id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);

    /* USERNAME VALIDATION */
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $error = "❌ Username must be 3–20 characters (letters, numbers, underscores).";
    } else {
        $check = $conn->prepare(
            "SELECT id FROM users WHERE username = ? AND id != ?"
        );
        $check->bind_param("si", $username, $user_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "❌ Username already taken.";
        }
    }

    /* PROFILE IMAGE */
    if (empty($error) && !empty($_FILES['profile_pic']['name'])) {

        $uploadDir = "assets/uploads/profiles/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . "_" . basename($_FILES['profile_pic']['name']);
        $filePath = $uploadDir . $fileName;
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
            $error = "❌ Invalid image format.";
        } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $error = "❌ Image must be under 2MB.";
        } else {
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], $filePath);

            $stmt = $conn->prepare(
                "UPDATE users
                 SET username=?, name=?, phone=?, profile_pic=?
                 WHERE id=?"
            );
            $stmt->bind_param("ssssi", $username, $name, $phone, $filePath, $user_id);
        }
    } elseif (empty($error)) {
        $stmt = $conn->prepare(
            "UPDATE users
             SET username=?, name=?, phone=?
             WHERE id=?"
        );
        $stmt->bind_param("sssi", $username, $name, $phone, $user_id);
    }

    if (empty($error) && $stmt->execute()) {
        $_SESSION['username'] = $username;
        $_SESSION['name'] = $name;
        $success = "✅ Profile updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile • TRX‑FITzest</title>

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">

<style>

:root {
    --gold: #FFD700;
    --orange: #FF6B35;

    --bg-main: #0F0F0F;
    --bg-card: rgba(38,38,38,0.96);

    --text-primary: #FFD700;
    --text-secondary: rgba(255,215,0,0.75);
    --text-muted: rgba(255,215,0,0.55);
    --text-accent: #FFD700;
}

html[data-theme="light"] {
    --bg-main: #f6f6f6;
    --text-primary: #C99700;
    --text-secondary: #A67C00;
    --text-muted: #8A6A00;
    --text-accent: #C99700;
}


body {
    background: var(--bg-main);
    color: var(--text-primary);
    font-family: 'Poppins', sans-serif;
    padding-top: 100px;
    position: relative;
    overflow: hidden;
}

body::before {
    content:'';
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background-image: url('assets/img/gym-bg-desktop.jpg.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    z-index: -2;
    animation: gymBreath 20s ease-in-out infinite;
    filter: brightness(0.5);
}
body::after {
    content:'';
    position: fixed;
    inset:0;
    background: rgba(0,0,0,0.3);
    z-index:-1;
}
@keyframes gymBreath {
    0%,100% { transform: scale(1); }
    50% { transform: scale(1.03); }
}

.navbar {
    background: rgba(0,0,0,0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255,215,0,0.25);
}

.navbar-brand {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2rem;
    letter-spacing: 2px;
    background: linear-gradient(135deg,#FFD700,#FF6B35);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.glass-card {
    max-width: 560px;
    margin: auto;
    background: var(--bg-card);
    border-radius: 35px;
    padding: 3rem 2.5rem;
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(25px);
    box-shadow: 0 40px 90px rgba(0,0,0,0.7),
                inset 0 1px 0 rgba(255,255,255,0.08);
    text-align:center;
}

.profile-img {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--gold);
    box-shadow: 0 0 30px rgba(255,215,0,0.8);
}

.text-muted { color: var(--text-muted)!important; }
.text-gold-gradient {
    background: linear-gradient(135deg,#FFD700,#FFB700,#FF6B35);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.form-label { color: var(--text-primary); }

.form-control {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,215,0,0.35);
    color: var(--text-primary);
    border-radius: 14px;
}

.form-control::placeholder { color: rgba(255,215,0,0.5); }

.form-control:focus {
    background: rgba(255,255,255,0.08);
    border-color: var(--gold);
    box-shadow: 0 0 15px rgba(255,215,0,0.4);
    color: var(--text-primary);
}

.btn-gold {
    background: linear-gradient(135deg,#FFD700,#FF6B35);
    border: none;
    font-weight: 700;
    padding: 14px;
    border-radius: 50px;
    box-shadow: 0 12px 28px rgba(255,107,53,0.6);
}

.btn-gold:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 20px 45px rgba(255,107,53,0.8);
}

.alert-success,
.alert-danger {
    color: #111 !important;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark fixed-top">
    <div class="container d-flex justify-content-between">
        <a href="index.php" class="navbar-brand">TRX‑FITzest</a>
        <a href="index.php" class="text-decoration-none fw-semibold" style="color:var(--text-accent)">⬅ Back</a>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <div class="glass-card">

        <img src="<?= $user['profile_pic'] ?: 'assets/img/default-avatar.png' ?>" class="profile-img mb-3">

        <p class="text-gold-gradient fw-semibold mb-0">
            @<?= htmlspecialchars($user['username']) ?>
        </p>

        <p class="text-muted mb-4"><?= htmlspecialchars($user['email']) ?></p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3 text-start">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control"
                       value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Email (locked)</label>
                <input type="email" class="form-control"
                       value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($user['phone']) ?>">
            </div>

            <div class="mb-4 text-start">
                <label class="form-label">Profile Picture</label>
                <input type="file" name="profile_pic" class="form-control">
            </div>

            <button class="btn btn-gold w-100">Save Changes</button>
        </form>

    </div>
</div>

</body>
</html>