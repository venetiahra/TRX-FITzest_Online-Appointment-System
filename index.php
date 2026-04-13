<?php   
session_start(); 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
include "config/database.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$events = [];
$stmt = $conn->prepare("SELECT id, training_date, training_time, training_type, goal FROM training_sessions WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $start = $row['training_date'];
    if (!empty($row['training_time'])) {
        $start .= 'T' . date('H:i:s', strtotime($row['training_time']));
    }
    $events[] = [
        'id' => $row['id'],
        'title' => $row['training_type'],
        'start' => $start,
        'color' => '#FF6B35',
        'textColor' => '#FFFFFF',
        'goal' => $row['goal'] ?? '',
        'classNames' => 'premium-event'
    ];
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TRX-FITzest • Train Like a Beast</title>
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
<link href="fullcalendar/main.min.css" rel="stylesheet">
<style>
:root { 
    --bg-dark: #0F0F0F; 
    --bg-light: #f8f9fa;
    --text-dark: #fff;
    --text-light: #212529;
    --gold: #FFD700; 
    --orange: #FF6B35; 
    --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FF6B35 100%);
    --gradient-fire: linear-gradient(135deg, #FF6B35 0%, #F7931E 50%, #FF4500 100%);
}

[data-theme="dark"] {
    --bg-primary: var(--bg-dark);
    --text-primary: var(--text-dark);
    --card-bg: rgba(15,15,15,0.98);
    --navbar-bg: rgba(0,0,0,0.95);
    --event-color: #FF6B35;
    --event-text: #FFFFFF;
}

[data-theme="light"] {
    --bg-primary: var(--bg-light);
    --text-primary: var(--text-light);
    --card-bg: rgba(255,255,255,0.95);
    --navbar-bg: rgba(255,255,255,0.98);
    --event-color: #FFD700;
    --event-text: #000000;
}

body { 
    font-family: 'Poppins', sans-serif; 
    background: var(--bg-primary);
    color: var(--text-primary);
    overflow-x: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.navbar { 
    background: var(--navbar-bg) !important; 
    backdrop-filter: blur(20px); 
    border-bottom: 1px solid rgba(255,215,0,0.2);
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    animation: navbarSlide 0.8s cubic-bezier(0.25, 0.1, 0.25, 1) forwards;
}

@keyframes navbarSlide {
    from { transform: translateY(-100%); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.navbar-brand-group {
    display: flex;
    align-items: center;
    gap: 12px;
}

.navbar-brand {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.2rem;
    letter-spacing: 2px;
    background: var(--gradient-gold);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0;
}

.profile-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--gold);
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    animation: profilePulse 4s ease-in-out infinite;
    cursor: pointer;
}

.profile-icon:hover {
    transform: scale(1.15) rotate(8deg);
    box-shadow: 0 0 40px rgba(255, 107, 53, 0.8);
    border-color: #FF6B35;
}

@keyframes profilePulse {
    0%, 100% { box-shadow: 0 0 25px rgba(255, 215, 0, 0.6); }
    50% { box-shadow: 0 0 35px rgba(255, 215, 0, 0.9); }
}

.hero { 
    background: linear-gradient(135deg, rgba(0,0,0,0.88), rgba(139,92,246,0.35)),
                url('assets/images/hero-gym.jpg') center/cover no-repeat fixed;
    height: 460px; 
    border-radius: 0 0 70px 70px;
    display: flex; 
    align-items: center;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 30% 40%, rgba(255,107,53,0.4) 0%, transparent 60%),
                radial-gradient(circle at 70% 70%, rgba(139,92,246,0.3) 0%, transparent 60%);
    animation: heroBreath 12s ease-in-out infinite;
}

@keyframes heroBreath {
    0%, 100% { opacity: 0.7; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.08); }
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        url('assets/img/gym-bg-desktop.jpg.png'),
        url('assets/img/gym-bg-mobile.jpg.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    z-index: -2;
    animation: gymBreath 20s ease-in-out infinite;
}

@media (max-width: 768px) {
    body::before {
        background-image: url('assets/img/gym-bg-mobile.jpg.png') !important;
        background-attachment: scroll;
    }
}

[data-theme="dark"] body::after {
    background: linear-gradient(
        135deg,
        rgba(0,0,0,0.6),
        rgba(15,15,15,0.9)
    );
}

[data-theme="light"] body::after {
    background: linear-gradient(
        135deg,
        rgba(255,255,255,0.5),
        rgba(255,255,255,0.85)
    );
}
@keyframes gymBreath {
    0%, 100% { transform: scale(1.02); filter: brightness(1.1); }
    50% { transform: scale(1.05); filter: brightness(1.15); }
}

.glass-card {
    background: var(--card-bg);
    border: 2px solid transparent;
    border-radius: 30px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1);
    backdrop-filter: blur(25px);
    padding: 2rem 1.5rem;
    max-width: 800px;
    margin: 2rem auto;
    transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    animation: cardFloat 6s ease-in-out infinite;
}

.glass-card:hover {
    transform: translateY(-15px) rotateX(5deg) rotateY(5deg) scale(1.01);
    box-shadow: 0 45px 90px rgba(255,107,53,0.25);
    border-color: rgba(255,215,0,0.3);
}

.glass-card h1, .glass-card h2 {
    font-size: 1.8rem;
}

.glass-card p {
    font-size: 0.95rem;
    line-height: 1.4;
}

@keyframes cardFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-12px); }
}

.calendar-btn-container {
    display: flex;
    justify-content: center;
    margin-top: 2.5rem;
}

.bubbly-btn {
    background: var(--gradient-fire);
    color: #000;
    font-weight: 700;
    border: none;
    border-radius: 50px;
    padding: 18px 50px;
    box-shadow: 0 12px 30px rgba(255,107,53,0.5), inset 0 2px 0 rgba(255,255,255,0.4);
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-size: 1.1rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    animation: btnFloat 3s ease-in-out infinite;
}

.bubbly-btn::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -100%;
    width: 50%;
    height: 300%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.7), transparent);
    transform: skewX(-25deg);
    animation: shine 4s infinite linear;
}

@keyframes shine {
    0%   { left: -100%; }
    20%  { left: 300%; }
    100% { left: 300%; }
}

.bubbly-btn:hover {
    transform: translateY(-12px) scale(1.1);
    box-shadow: 0 25px 55px rgba(255,107,53,0.7);
}

@keyframes btnFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

#calendar {
    background: rgba(10,10,10,0.6);
    border-radius: 24px;
    padding: 1.5rem;
    border: 1px solid rgba(241, 239, 224, 0.15);
}

.premium-event {
    animation: eventPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    border-radius: 12px !important;
}

@keyframes eventPop {
    0% { transform: scale(0.6) translateY(30px); opacity: 0; }
    100% { transform: scale(1) translateY(0); opacity: 1; }
}

.fc .fc-toolbar-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.6rem;
    background: var(--gradient-gold);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.mode-toggle {
    font-size: 1.5rem;
    transition: all 0.4s ease;
    filter: brightness(1.2);
    padding: 8px;
    border-radius: 50%;
    background: rgba(255,215,0,0.2);
}

.mode-toggle:hover {
    transform: rotate(180deg) scale(1.3);
    background: rgba(255,215,0,0.4);
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(50px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
    <div class="navbar-brand-group">
        <a href="index.php" class="navbar-brand">TRX-FITzest</a>
        <a href="profile.php">
            <img src="<?= htmlspecialchars($user['profile_pic'] ?? 'assets/img/default-avatar.png') ?>" 
                 alt="Profile" 
                 class="profile-icon"
                 onerror="this.src='assets/img/default-avatar.png';">
        </a>
    </div>
    
    <div class="d-flex align-items-center gap-3 ms-auto">
        <span class="text-warning fw-medium d-none d-md-inline">
            Hey, <?= htmlspecialchars($_SESSION['name'] ?? $user['name'] ?? 'Champion') ?> 💪
        </span>

        <span class="badge bg-warning text-dark fs-6 shadow"><?= count($events) ?> Session<?= count($events) !== 1 ? 's' : '' ?></span>
        <button id="themeToggle" class="btn btn-link text-warning mode-toggle"></button>
        <a href="logout.php" class="btn bubbly-btn btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="hero mt-5 pt-5">
<div class="container text-center">
    <h1 class="display-3 fw-bold mb-3" style="animation: fadeInUp 1s ease forwards;">READY TO CRUSH IT?</h1>
    <p class="lead mb-4 fs-4 text-white" style="animation: fadeInUp 1.2s ease forwards;">Book your training session and dominate today</p>
    <a href="book.php?date=<?= date('Y-m-d') ?>" 
       class="btn bubbly-btn fs-5 px-5 py-3"
       style="animation: fadeInUp 1.4s ease forwards;">
        Book Session Now 💪
    </a>
    <p class="mt-4 text-white-50" style="animation: fadeInUp 1.6s ease forwards;">or tap any date on the calendar below</p>
</div>
</div>

<div class="glass-card text-center mb-5">
    <h1 class="display-5 fw-bold mb-4" style="background: var(--gradient-gold); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        ⚡ MY TRAINING CALENDAR
    </h1>
    <p class="lead text-white-50 mb-5">
        Track your booked sessions and dominate your fitness journey
    </p>
    
    <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
        <span class="badge bg-warning text-dark fs-6 px-4 py-2 rounded-pill shadow">
            <?= count($events) ?> Upcoming Session<?= count($events) !== 1 ? 's' : '' ?>
        </span>
    </div>
</div>

<div class="glass-card">
    <h2 class="mb-5 text-center">📅 Your Training Schedule</h2>
    <div id="calendar"></div>
    
    <div class="calendar-btn-container mt-5">
        <a href="dashboard.php" class="btn bubbly-btn">
            📅 View Full Calendar
        </a>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="fullcalendar/main.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('themeToggle');
    const html = document.documentElement;
    
    let currentTheme = localStorage.getItem('theme') || 'dark';
    html.setAttribute('data-theme', currentTheme);
    toggleBtn.textContent = currentTheme === 'dark' ? '☀️' : '🌙';
    
    function toggleTheme() {
        const isDark = html.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        
        html.setAttribute('data-theme', newTheme);
        toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
        localStorage.setItem('theme', newTheme);
        
        if (window.calendar) {
            window.calendar.refetchEvents();
        }
    }
    
    toggleBtn.addEventListener('click', toggleTheme);
    
    var calendarEl = document.getElementById('calendar');
    window.calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { 
            left: 'prev,next today', 
            center: 'title', 
            right: 'dayGridMonth,timeGridWeek' 
        },
        height: 640,
        events: <?= json_encode($events, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        eventDisplay: 'block',
        eventDidMount: function(info) {
            const isDark = html.getAttribute('data-theme') === 'dark';
            info.el.style.backgroundColor = isDark ? '#FF6B35' : '#FFD700';
            info.el.style.color = isDark ? '#FFFFFF' : '#000000';
            info.el.style.borderColor = isDark ? '#FF6B35' : '#FFD700';
            info.el.style.borderRadius = '12px';
            info.el.classList.add('premium-event');
        }
    });
    
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'data-theme') {
                if (window.calendar) {
                    window.calendar.refetchEvents();
                }
            }
        });
    });
    
    observer.observe(html, { attributes: true