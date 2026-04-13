<?php 
session_start(); 
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRX-FITzest • Register</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root { 
            --bg-dark:#1A1A1A; 
            --gold:#FFD700; 
            --orange:#FF8C00; 
        }
        [data-bs-theme="dark"] { 
            --body-bg:var(--bg-dark); 
            --card-bg:rgba(26,26,26,0.92); 
            --text-color:#fff; 
        }
        [data-bs-theme="light"] { 
            --body-bg:#f8f9fa; 
            --card-bg:#ffffff; 
            --text-color:#1A1A1A; 
        }
        body {
            font-family:'Poppins',sans-serif;
            background:var(--body-bg);
            color:var(--text-color);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            position:relative;
            overflow:hidden;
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

        .glass-card {
            background:var(--card-bg);
            border:1px solid rgba(255,215,0,0.3);
            border-radius:28px;
            box-shadow:0 15px 40px rgba(0,0,0,0.5);
            backdrop-filter:blur(12px);
        }

        .bubbly-btn {
            background:linear-gradient(135deg,var(--orange),var(--gold));
            color:#000;
            font-weight:700;
            border:none;
            border-radius:50px;
            padding:14px 40px;
            box-shadow:0 8px 25px rgba(255,140,0,0.4);
            transition:all 0.3s ease;
        }
        .bubbly-btn:hover { transform:translateY(-5px) scale(1.05); }

        a.text-warning:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="glass-card p-5">
                <div class="text-center mb-4">
                    <h1 class="display-4 fw-bold" style="color:#FFD700;">TRX-FITZEST</h1>
                    <p class="lead">Join the Fitzest</p>
                </div>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                <?php endif; ?>
                
                <form action="register_process.php" method="POST">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn bubbly-btn w-100">Create Account 💪</button>
                </form>
                
                <div class="text-center mt-4">
                    <p>Already have an account? <a href="login.php" class="text-warning fw-bold">Login Here →</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>