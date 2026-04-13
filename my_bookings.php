<?php 
session_start(); 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
include "config/database.php";
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitForge • My Bookings</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #1A1A1A;
            --bg-black: #000000;
            --gold: #FFD700;
            --orange: #FF8C00;
        }
        [data-bs-theme="dark"] { --body-bg: var(--bg-dark); --card-bg: rgba(26,26,26,0.92); --text-color: #fff; }
        [data-bs-theme="light"] { --body-bg: #f8f9fa; --card-bg: #ffffff; --text-color: #1A1A1A; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--body-bg);
            color: var(--text-color);
            transition: all 0.4s ease;
        }
        .navbar { background: var(--bg-black) !important; backdrop-filter: blur(12px); }
        h1, h2, .navbar-brand {
            font-family: 'Bebas Neue', sans-serif;
            color: var(--gold);
            letter-spacing: 2px;
        }
        .bubbly-btn {
            background: linear-gradient(135deg, var(--orange), var(--gold));
            color: #000;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            box-shadow: 0 8px 25px rgba(255,140,0,0.4);
            transition: all 0.4s ease;
        }
        .bubbly-btn:hover {
            transform: translateY(-6px) scale(1.08);
        }
        .glass-card {
            background: var(--card-bg);
            border: 1px solid rgba(255,215,0,0.25);
            border-radius: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            backdrop-filter: blur(10px);
        }
        .mode-toggle { cursor: pointer; font-size: 1.4rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-2" href="index.php">FITFORGE</a>
        <div class="d-flex align-items-center gap-3">
            <a href="index.php" class="btn btn-outline-light btn-sm">Calendar</a>
            <a href="my_bookings.php" class="btn bubbly-btn btn-sm">My Bookings</a>
            <span class="text-warning">Hey, <?= htmlspecialchars($_SESSION['username'] ?? 'Champion') ?> 💪</span>
            <button id="themeToggle" class="btn btn-link text-warning mode-toggle">☀️</button>
            <a href="logout.php" class="btn bubbly-btn btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <h2 class="text-center mb-4">My Training Sessions</h2>
    
    <div class="glass-card p-4">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Session Type</th>
                    <th>Goal</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->prepare("SELECT * FROM training_sessions 
                                       WHERE user_id = ? 
                                       ORDER BY training_date DESC, training_time ASC");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['training_date']) ?></td>
                        <td><?= htmlspecialchars($row['training_time']) ?></td>
                        <td><?= htmlspecialchars($row['training_type']) ?></td>
                        <td><?= htmlspecialchars($row['goal'] ?? '-') ?></td>
                        <td>
                            <span class="badge bg-<?= $row['status']=='Approved' ? 'success' : ($row['status']=='Cancelled' ? 'danger' : 'warning') ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Pending') { ?>
                                <a href="cancel_booking.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-outline-danger btn-sm bubbly-btn"
                                   onclick="return confirm('Cancel this booking?')">
                                    Cancel
                                </a>
                            <?php } else { ?>
                                <span class="text-muted">—</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        
        <?php if ($result->num_rows == 0): ?>
            <div class="text-center py-5">
                <p class="lead">No bookings yet.</p>
                <a href="index.php" class="btn bubbly-btn">Book Your First Session</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn = document.getElementById('themeToggle');
const html = document.documentElement;
toggleBtn.addEventListener('click', () => {
    if (html.getAttribute('data-bs-theme') === 'dark') {
        html.setAttribute('data-bs-theme', 'light');
        toggleBtn.textContent = '🌙';
    } else {
        html.setAttribute('data-bs-theme', 'dark');
        toggleBtn.textContent = '☀️';
    }
});
</script>
</body>
</html>