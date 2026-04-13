<?php 
session_start(); 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
include "config/database.php";

$events = [];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT id, training_date, training_time, training_type, goal FROM training_sessions WHERE user_id = ? ORDER BY training_date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    if (!empty($row['training_time'])) {
        $start = $row['training_date'] . 'T' . substr($row['training_time'], 0, 8);
        $allDay = false;
    } else {
        $start = $row['training_date'];
        $allDay = true;
    }

    $events[] = [
        'id'        => (int)$row['id'],
        'title'     => $row['training_type'],
        'start'     => $start,
        'allDay'    => $allDay,
        'color'     => '#FF6B35',
        'textColor' => '#FFFFFF',
        'goal'      => $row['goal'] ?? ''
    ];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TRX-FITzest • Full Calendar Dashboard</title>
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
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
    transition: all 0.3s ease;
    padding-top: 100px;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: url('assets/img/gym-bg-desktop.jpg.png') center/cover no-repeat fixed;
    z-index: -1;
}

.fc .fc-event { background: rgba(200, 200, 200, 0.2) !important; border-radius: 14px !important; font-weight: 700; padding: 4px 8px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; color: #00BFFF !important; text-shadow: 0 0 4px #FFD700,0 0 8px #FFD700; box-shadow: 0 0 10px #FFD700,0 0 20px #FFD700; transition: all 0.3s ease; }
.fc .fc-event .fc-event-title { display: block; font-size: 1rem; line-height: 1.2; color: #fffffb !important; }
.fc .fc-event .fc-event-time { display: block; font-size: 0.85rem; color: #FFFFFF !important; text-shadow: 0 0 2px #FFD700,0 0 4px #FFD700; }
.fc .fc-event:hover { transform: scale(1.08); text-shadow: 0 0 6px #FFD700,0 0 12px #FFD700,0 0 18px #FFD700,0 0 30px #FFD700; box-shadow: 0 0 16px #FFD700,0 0 32px #FFD700,0 0 48px #FFD700; z-index: 9999; }

.navbar { background: var(--navbar-bg) !important; backdrop-filter: blur(20px); border-bottom: 1px solid rgba(255,215,0,0.2); box-shadow: 0 8px 32px rgba(0,0,0,0.3); position: fixed !important; top: 0; width: 100%; z-index: 1000; }
.navbar-brand-group { display: flex; align-items: center; gap: 12px; }
.navbar-brand { font-family: 'Bebas Neue', sans-serif; font-size: 2.2rem; background: var(--gradient-gold); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin: 0; text-decoration: none; }
.profile-icon { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 3px solid var(--gold); box-shadow: 0 0 25px rgba(255, 215, 0, 0.6); cursor: pointer; }

.hero { background: linear-gradient(135deg, rgba(0,0,0,0.88), rgba(139,92,246,0.35)), url('assets/images/hero-gym.jpg') center/cover no-repeat fixed; height: 460px; border-radius: 0 0 70px 70px; display: flex; align-items: center; position: relative; overflow: hidden; margin-top: -100px; }

.glass-card { background: rgba(220, 220, 220, 0.35); border-radius: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.1); backdrop-filter: blur(25px); padding: 3rem 2rem; transition: all 0.7s cubic-bezier(0.23, 1, 0.32, 1); animation: cardWave 6s ease-in-out infinite; }
@keyframes cardWave { 0%,100%{transform:translateY(0px);}25%{transform:translateY(-6px) rotate(-0.2deg);}50%{transform:translateY(-12px) rotate(0.2deg);}75%{transform:translateY(-6px) rotate(-0.2deg);} }

.bubbly-btn { background: var(--gradient-fire); color: #000; font-weight:700; border:none; border-radius:50px; padding:18px 50px; text-transform:uppercase; font-size:1.1rem; display:inline-block; transition:all 0.4s ease; text-decoration:none; }
.bubbly-btn:hover { transform: translateY(-6px) scale(1.05); }
#calendar { min-height: 600px; border-radius: 20px; }
.mode-toggle { font-size: 1.5rem; cursor:pointer; transition: all 0.4s ease; }
.mode-toggle:hover { transform: rotate(180deg) scale(1.2); }

@media (max-width: 768px){ .navbar-brand{font-size:1.8rem;} .hero{height:350px;margin-top:-80px;} .glass-card{padding:2rem 1rem;border-radius:30px;} #calendar{min-height:500px;} }

</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <div class="navbar-brand-group">
            <a href="index.php" class="navbar-brand">TRX-FITzest</a>
            <a href="profile.php">
                <img src="<?= htmlspecialchars($user['profile_pic'] ?? 'assets/img/default-avatar.png') ?>" alt="Profile" class="profile-icon" onerror="this.src='assets/img/default-avatar.png';">
            </a>
        </div>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-warning fw-medium d-none d-md-inline"><?= htmlspecialchars($_SESSION['name'] ?? $user['name'] ?? 'Champion') ?></span>
            <span class="badge bg-warning text-dark fs-6 shadow"><?= count($events) ?> Session<?= count($events) !== 1 ? 's' : '' ?></span>
            <button id="themeToggle" class="btn btn-link text-warning mode-toggle"></button>
            <a href="logout.php" class="btn bubbly-btn btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="hero">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-3" style="color: white !important;">FULL CALENDAR DASHBOARD</h1>
        <p class="lead mb-4 fs-4 text-white">Complete view of all your training sessions</p>
        <a href="book.php?date=<?= date('Y-m-d') ?>" class="btn bubbly-btn fs-5 px-5 py-3">Book New Session 💪</a>
    </div>
</div>

<div class="container mt-5 pb-5">
    <div class="glass-card">
        <h2 class="mb-5 text-center">⚡ Complete Training Calendar</h2>

        <?php if(empty($events)): ?>
        <div class="no-events">
            <h4>🏋️ No training sessions booked yet</h4>
            <p>Click any date to book your first session and unleash the beast! 🔥</p>
            <a href="book.php?date=<?= date('Y-m-d') ?>" class="btn bubbly-btn mt-4">Book First Session</a>
        </div>
        <?php endif; ?>

        <div id="calendar"></div>
    </div>
</div>

<div id="eventModal" class="modal" style="display:none; position:fixed; inset:0; background: rgba(0,0,0,0.6); z-index:10000; align-items:center; justify-content:center;">
    <div style="background: rgba(245,245,245,0.95); color:#000; border-radius:20px; padding:2rem; min-width:300px; max-width:400px; box-shadow:0 8px 30px rgba(0,0,0,0.3); position:relative; text-align:center;">
        <span id="closeModal" style="position:absolute; top:10px; right:15px; font-size:1.5rem; cursor:pointer;">&times;</span>
        <h3 id="modalTitle" style="margin-bottom:0.5rem;"></h3>
        <p id="modalTime" style="margin:0.2rem 0; font-weight:600;"></p>
        <p id="modalGoal" style="margin-top:0.5rem;"></p>
        <button id="printConfirmation" class="btn bubbly-btn mt-3" style="display:none;">Print Confirmation</button>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('themeToggle');
    const html = document.documentElement;
    let currentTheme = localStorage.getItem('theme') || 'dark';
    html.setAttribute('data-theme', currentTheme);
    toggleBtn.textContent = currentTheme === 'dark' ? '☀️' : '🌙';
    toggleBtn.addEventListener('click', function() {
        const newTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', newTheme);
        toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
        localStorage.setItem('theme', newTheme);
    });

    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView:'dayGridMonth',
        headerToolbar:{ left:'prev,next today', center:'title', right:'dayGridMonth,timeGridWeek,timeGridDay' },
        events: <?= json_encode($events) ?>,
        height:'auto',
        dayMaxEvents:true,
        eventClick: function(info){
            info.jsEvent.preventDefault();
            document.getElementById('modalTitle').textContent = info.event.title;
            document.getElementById('modalTime').textContent = info.event.start ? "📅 " + info.event.start.toLocaleDateString() + " ⏰ " + info.event.start.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'}) : "All Day Event";
            document.getElementById('modalGoal').textContent = info.event.extendedProps.goal || '';
            document.getElementById('eventModal').style.display = 'flex';
            const printBtn = document.getElementById('printConfirmation');
            printBtn.style.display = 'inline-block';
            printBtn.onclick = function() {
                const sessionId = info.event.id;
                window.open('pdf/generate_pdf.php?user_id=<?= $user_id ?>&session_id=' + sessionId,'_blank');
            };
        }
    });
    calendar.render();

    document.getElementById('closeModal').addEventListener('click',()=>document.getElementById('eventModal').style.display='none');
    window.addEventListener('click', e=>{ if(e.target.id==='eventModal'){ document.getElementById('eventModal').style.display='none'; } });
});
</script>
</body>
</html>