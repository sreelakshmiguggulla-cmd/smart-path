<?php
// ===============================================
// FILE: login.php
// ===============================================
require_once 'config/database.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_email'] = $user['email'];

            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LearnSmart</title>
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

        .navbar h2 {
            color: white;
        }

        .nav-links a {
            color: #E6F0E8;
            text-decoration: none;
            margin-left: 28px;
        }

        .nav-links a:hover {
            color: white;
            text-decoration: underline;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background: white;
            padding: 40px 32px;
            border-radius: 32px;
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
        }

        h2 {
            color: var(--dark-green);
            margin-bottom: 8px;
        }

        .subtitle {
            margin-bottom: 32px;
            color: #4b5563;
        }

        .input-group {
            margin-bottom: 24px;
        }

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
            box-shadow: 0 0 0 2px rgba(42, 110, 58, 0.2);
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
        }

        .btn:hover {
            background-color: var(--accent-green);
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

        a {
            color: var(--accent-green);
            text-decoration: none;
        }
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
        <h2>Welcome Back</h2>
        <p class="subtitle">Log in to continue your personalized learning journey</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label for="email">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="student@example.com"
                    value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn">Sign In</button>

            <p style="text-align: center; margin-top: 24px;">
                Don't have an account?
                <a href="register.php">Create account</a>
            </p>
        </form>
    </div>

    <div class="footer">
        <p>© 2026 LearnSmart — Empower your future</p>
    </div>
</body>
</html>
