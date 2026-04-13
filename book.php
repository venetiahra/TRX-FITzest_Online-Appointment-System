<?php   
session_start(); 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
$date = $_GET['date'] ?? date('Y-m-d');
$showSuccess = isset($_GET['success']) && $_GET['success'] == 1;

include "config/database.php";
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, profile_pic, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TRX-FITzest • Book Training</title>
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
:root { 
    --bg-dark: #0F0F0F; --bg-light: #f8f9fa;
    --text-dark: #fff; --text-light: #212529;
    --gold: #FFD700; --orange: #FF6B35; 
    --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FF6B35 100%);
    --gradient-fire: linear-gradient(135deg, #FF6B35 0%, #F7931E 50%, #FF4500 100%);
}

[data-theme="dark"] {
    --bg-primary: var(--bg-dark);
    --text-primary: var(--text-dark);
    --card-bg: rgba(15,15,15,0.98);
    --navbar-bg: rgba(0,0,0,0.95);
}

[data-theme="light"] {
    --bg-primary: var(--bg-light);
    --text-primary: var(--text-light);
    --card-bg: rgba(255,255,255,0.95);
    --navbar-bg: rgba(255,255,255,0.98);
}

body { 
    font-family: 'Poppins', sans-serif; 
    background: var(--bg-primary);
    color: var(--text-primary);
    overflow-x: hidden;
    transition: all 0.4s ease;
    padding-top: 100px;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: url('assets/img/gym-bg-desktop.jpg.png') center/cover no-repeat fixed;
    z-index: -1;
}

.navbar { 
    background: var(--navbar-bg) !important; 
    backdrop-filter: blur(20px); 
    border-bottom: 1px solid rgba(255,215,0,0.2);
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
}

.navbar-brand {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.2rem;
    background: var(--gradient-gold);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0; text-decoration: none;
}

.profile-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--gold);
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
    cursor: pointer;
}

.glass-card {
    background: var(--card-bg);
    border-radius: 40px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.1);
    backdrop-filter: blur(25px);
    padding: 3rem 2rem;
    max-width: 700px;
    margin: 2rem auto;
    transition: all 0.7s cubic-bezier(0.23, 1, 0.32, 1);
    animation: cardWave 6s ease-in-out infinite;
}

@keyframes cardWave {
    0%, 100% { transform: translateY(0px); }
    25% { transform: translateY(-6px) rotate(-0.2deg); }
    50% { transform: translateY(-12px) rotate(0.2deg); }
    75% { transform: translateY(-6px) rotate(-0.2deg); }
}

.bubbly-btn {
    background: var(--gradient-fire); color: #000; font-weight: 700; border: none;
    border-radius: 50px; padding: 18px 50px;
    text-transform: uppercase; font-size: 1.1rem; display: inline-block;
    transition: all 0.4s ease; text-decoration: none;
}
.bubbly-btn:hover { transform: translateY(-6px) scale(1.05); }

form .form-label { font-weight: 700; color:#fff; }
input, select, textarea { border-radius: 12px; padding: 0.75rem; font-size: 1rem; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
    <a href="index.php" class="navbar-brand">TRX-FITzest</a>
    <div class="d-flex align-items-center gap-3 ms-auto">
        <a href="profile.php">
            <img src="<?= htmlspecialchars($user['profile_pic'] ?? 'assets/img/default-avatar.png') ?>" alt="Profile" class="profile-icon" onerror="this.src='assets/img/default-avatar.png';">
        </a>
        <button id="themeToggle" class="btn btn-link text-warning mode-toggle"></button>
        <a href="logout.php" class="btn bubbly-btn btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-5 pt-5">
    <div class="glass-card">
        <h2 class="text-center mb-4">Book Training Session</h2>

        <form id="bookingForm" action="book_process.php" method="POST">
            <div class="mb-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control form-control-lg" value="<?= htmlspecialchars($date) ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Training Type</label>
                <select name="training_type" class="form-select form-select-lg" required>
                    <option value="">-- Choose Type --</option>
                    <option value="Personal Training">Personal Training</option>
                    <option value="HIIT">HIIT</option>
                    <option value="Strength Training">Strength Training</option>
                    <option value="Yoga / Mobility">Yoga / Mobility</option>
                    <option value="Cardio Session">Cardio Session</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Time</label>
                <input type="time" name="time" class="form-control form-control-lg" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Confirmation Email</label>
                <input type="email" name="client_email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" class="form-control form-control-lg" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Goal for this session (optional)</label>
                <textarea name="goal" class="form-control" rows="4" placeholder="e.g. Focus on chest & shoulders..."></textarea>
            </div>
            <button type="submit" class="btn bubbly-btn w-100 fs-5">Confirm Booking 💪</button>
        </form>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
// Theme toggle
const toggleBtn = document.getElementById('themeToggle');
const html = document.documentElement;
let currentTheme = localStorage.getItem('theme') || 'dark';
html.setAttribute('data-theme', currentTheme);
toggleBtn.textContent = currentTheme === 'dark' ? '☀️' : '🌙';
toggleBtn.addEventListener('click', () => {
    const isDark = html.getAttribute('data-theme') === 'dark';
    const newTheme = isDark ? 'light' : 'dark';
    html.setAttribute('data-theme', newTheme);
    toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    localStorage.setItem('theme', newTheme);
});

const bookingForm = document.getElementById('bookingForm');
bookingForm.addEventListener('submit', function() {
    alert("✅ Booking added! A confirmation will be sent to you once approved. Thank you!");
});
</script>

</body>
</html>