<?php
// ===============================================
// FILE: dashboard.php
// ===============================================
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['user_name'] ?? 'Student';
$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | LearnSmart</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --dark-green: #0F2B14;
            --accent-green: #2A6E3A;
            --light-bg: #F9FBF9;
            --card-border: #E2E8E2;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--light-bg);
            color: #1f2937;
        }

        .navbar {
            background-color: var(--dark-green);
            color: white;
            padding: 18px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .navbar h2 {
            font-size: 1.6rem;
        }

        .nav-links a {
            color: #E6F0E8;
            text-decoration: none;
            margin-left: 24px;
        }

        .nav-links a:hover {
            color: white;
            text-decoration: underline;
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 24px;
        }

        .welcome-card {
            background: white;
            padding: 36px;
            border-radius: 28px;
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--card-border);
            margin-bottom: 30px;
        }

        .welcome-card h1 {
            color: var(--dark-green);
            margin-bottom: 12px;
        }

        .welcome-card p {
            color: #4b5563;
            line-height: 1.6;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 24px;
            border: 1px solid var(--card-border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.04);
        }

        .card h3 {
            color: var(--dark-green);
            margin-bottom: 12px;
        }

        .card p {
            color: #4b5563;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-block;
            background: var(--dark-green);
            color: white;
            padding: 12px 18px;
            border-radius: 24px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn:hover {
            background: var(--accent-green);
        }

        .footer {
            background-color: var(--dark-green);
            color: #CCDDCC;
            text-align: center;
            padding: 24px;
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>LearnSmart</h2>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
            <a href="courses.php">Courses</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h1>
                Welcome back,
                <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>
            </h1>
            <p>
                Logged in as:
                <?php echo htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <p style="margin-top: 10px;">
                Continue your personalized learning journey and explore new courses.
            </p>
        </div>

        <div class="grid">
            <div class="card">
                <h3>My Courses</h3>
                <p>View your enrolled courses and continue learning.</p>
                <a href="courses.php" class="btn">Open Courses</a>
            </div>

            <div class="card">
                <h3>Progress</h3>
                <p>Track your learning milestones and achievements.</p>
                <a href="#" class="btn">View Progress</a>
            </div>

            <div class="card">
                <h3>Profile</h3>
                <p>Update your account details and preferences.</p>
                <a href="profile.php" class="btn">Edit Profile</a>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© 2026 LearnSmart — Empower your future</p>
    </div>
</body>
</html>
