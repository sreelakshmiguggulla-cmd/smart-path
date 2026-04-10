<?php
// ===============================================
// FILE: register.php
// ===============================================
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';
$fullname = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'An account with this email already exists';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)');

            if ($stmt->execute([$fullname, $email, $hashedPassword])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $fullname;
                $_SESSION['user_email'] = $email;

                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | LearnSmart</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --dark-green: #0F2B14;
            --accent-green: #2A6E3A;
            --light-bg: #F9FBF9;
            --border: #E2E8E2;
        }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--light-bg);
        }
        .navbar {
            background-color: var(--dark-green);
            padding: 18px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .navbar h2 { color: white; }
        .nav-links a {
            color: #E6F0E8;
            text-decoration: none;
            margin-left: 28px;
        }
        .container {
            max-width: 560px;
            margin: 60px auto;
            background: white;
            padding: 40px 32px;
            border-radius: 32px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }
        h2 { color: var(--dark-green); margin-bottom: 8px; }
        .subtitle { margin-bottom: 32px; color: #4b5563; }
        .input-group { margin-bottom: 20px; }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1A3A24;
        }
        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #CBD5C0;
            border-radius: 28px;
            font-size: 1rem;
        }
        input:focus {
            border-color: var(--accent-green);
            outline: none;
            box-shadow: 0 0 0 2px rgba(42,110,58,0.2);
        }
        .btn {
            background-color: var(--dark-green);
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 40px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 8px;
        }
        .error {
            background: #FEE2E2;
            color: #B91C1C;
            padding: 12px;
            border-radius: 28px;
            margin-bottom: 20px;
            text-align: center;
        }
        .footer {
            background-color: var(--dark-green);
            color: #CCDDCC;
            text-align: center;
            padding: 24px;
            margin-top: 60px;
        }
        a { color: var(--accent-green); text-decoration: none; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>LearnSmart</h2>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </div>

    <div class="container">
        <h2>Create Account</h2>
        <p class="subtitle">Start your personalized learning experience today</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="input-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn">Create Account</button>

            <p style="text-align: center; margin-top: 24px;">
                Already have an account?
                <a href="login.php">Sign in</a>
            </p>
        </form>
    </div>

    <div class="footer">
        <p>© 2026 LearnSmart — Empower your future</p>
    </div>
</body>
</html>