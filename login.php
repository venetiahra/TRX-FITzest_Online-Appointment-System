<?php 
session_start(); 
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TRX-FITzest • Train Like a Beast</title>
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
:root {
    --bg-dark:#0F0F0F;
    --bg-light:#f8f9fa;
    --text-dark:#fff;
    --text-light:#212529;
    --gold:#FFD700;
    --orange:#FF6B35;
    --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FF6B35 100%);
    --gradient-fire: linear-gradient(135deg, #FF6B35 0%, #F7931E 50%, #FF4500 100%);
}

body {
    font-family:'Poppins',sans-serif;
    background: var(--bg-dark);
    color: var(--text-dark);
    overflow-x: hidden;
    margin:0;
    min-height:100vh;
    transition: all 0.4s ease;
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
}

@keyframes gymBreath {
    0%, 100% { transform: scale(1.02); filter: brightness(1.1); }
    50% { transform: scale(1.05); filter: brightness(1.15); }
}

.hero {
    background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(15,15,15,0.85)),
                url('assets/images/hero-gym.jpg') center/cover no-repeat;
    padding: 120px 0 80px;
    text-align: center;
    position: relative;
}

.gym-name {
    font-family:'Bebas Neue',sans-serif;
    font-size:5.5rem;
    letter-spacing:8px;
    background: var(--gradient-gold);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow:0 0 40px rgba(255,215,0,0.6);
}

.tagline {
    font-size:1.6rem;
    max-width:650px;
    margin:20px auto;
}

.discount-badge {
    background: linear-gradient(135deg,#FF4500,#FFD700);
    color:#000;
    font-weight:900;
    padding:14px 40px;
    border-radius:50px;
    font-size:1.5rem;
    display:inline-block;
    box-shadow:0 12px 35px rgba(255,69,0,0.6);
    animation: discountPop 2.5s ease infinite alternate;
}

@keyframes discountPop {
    from { transform: scale(1); }
    to { transform: scale(1.1); }
}

.glass-card {
    background: rgba(15,15,15,0.95);
    border: 1px solid rgba(255,215,0,0.3);
    border-radius: 28px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.6);
    backdrop-filter: blur(12px);
}

.bubbly-btn {
    background: var(--gradient-fire);
    color: #000;
    font-weight: 700;
    border: none;
    border-radius: 50px;
    padding: 14px 40px;
    box-shadow:0 8px 25px rgba(255,140,0,0.4);
    transition: all 0.3s ease;
}

.bubbly-btn:hover {
    transform: translateY(-5px) scale(1.05);
}

.admin-btn {
    background: var(--gold);
    color:#000;
    font-weight:700;
    border:none;
    border-radius:50px;
    padding:10px 30px;
}

.admin-btn:hover {
    background:#FFB700;
}

@media(max-width:768px) {
    .gym-name { font-size:3.5rem; }
    .tagline { font-size:1.2rem; }
}
</style>
</head>
<body>

<div class="hero">
    <div class="container">
        <h1 class="gym-name">TRX-FITzest</h1>
        <p class="tagline lead">Train Hard. Become Stronger.<br>Where Beasts Are Forged.</p>
        <div class="my-4">
            <div class="discount-badge">🔥 FIRST SESSION - 30% OFF 🔥</div>
        </div>
    </div>
</div>

<div class="container mt-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="glass-card p-5 text-center">
                <h2 class="mb-4 fw-bold" style="color:#FFD700;">Login to Train</h2>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                <?php endif; ?>
                
                <form action="login_process.php" method="POST">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control form-control-lg" placeholder="Username or Email" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn bubbly-btn w-100 mb-3">Login to Train 💪</button>
                </form>
                
                <a href="admin/admin_login.php" class="btn admin-btn w-100">Admin Login 🔒</a>
                
                <div class="mt-4">
                    <p class="mb-0">No account yet? 
                        <a href="register.php" class="text-warning fw-bold">Join the Forge →</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>