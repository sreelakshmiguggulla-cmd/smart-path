<?php
// ===============================================
// FILE: contact.php (with database message storage)
// ===============================================
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Create contact_messages table if not exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $message])) {
            $success = 'Thank you for your message! We will get back to you within 24 hours.';
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 1200px; margin: 50px auto; padding: 0 24px; }
    .contact-wrapper { display: flex; flex-wrap: wrap; gap: 48px; margin-top: 32px; }
    .contact-form { flex: 1; background: white; padding: 40px; border-radius: 32px; box-shadow: 0 12px 24px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    .contact-info { flex: 1; background: var(--dark-green); padding: 40px; border-radius: 32px; color: white; }
    h1 { color: var(--dark-green); font-size: 2.5rem; }
    h2 { color: var(--dark-green); margin-bottom: 24px; }
    .contact-info h2 { color: white; margin-bottom: 24px; }
    .input-group { margin-bottom: 24px; }
    label { display: block; font-weight: 600; margin-bottom: 8px; color: #1A3A24; }
    .contact-info label { color: #E6F0E8; }
    input, textarea { width: 100%; padding: 14px 16px; border: 1px solid #CBD5C0; border-radius: 28px; font-size: 1rem; font-family: inherit; transition: 0.2s; }
    input:focus, textarea:focus { border-color: var(--accent-green); outline: none; box-shadow: 0 0 0 2px rgba(42,110,58,0.2); }
    .contact-info input, .contact-info textarea { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: white; }
    .contact-info input::placeholder, .contact-info textarea::placeholder { color: #CCDDCC; }
    .btn { background-color: var(--dark-green); color: white; border: none; padding: 14px 32px; border-radius: 40px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.2s; width: 100%; }
    .btn:hover { background-color: var(--accent-green); }
    .contact-info .btn { background: white; color: var(--dark-green); }
    .contact-info .btn:hover { background: #E6F0E8; }
    .error { background: #FEE2E2; color: #B91C1C; padding: 12px; border-radius: 28px; margin-bottom: 20px; text-align: center; }
    .success { background: #D1FAE5; color: #065F46; padding: 12px; border-radius: 28px; margin-bottom: 20px; text-align: center; }
    .info-detail { margin: 32px 0; }
    .info-item { margin: 24px 0; display: flex; align-items: center; gap: 16px; }
    .info-icon { font-size: 1.5rem; }
    .footer { background-color: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 60px; }
    @media (max-width: 768px) { .navbar { flex-direction: column; gap: 12px; } .nav-links a { margin: 0 12px; } .contact-wrapper { flex-direction: column; } }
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
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="container">
    <h1>Get in Touch</h1>
    <p style="font-size: 1.1rem; margin-top: 8px;">Have questions? We'd love to hear from you. Send us a message and our team will respond within 24 hours.</p>
    
    <div class="contact-wrapper">
      <div class="contact-form">
        <h2>Send us a Message</h2>
        <?php if($error): ?><div class="error"><?php echo phpspecialchars($error); ?></div><?php endif; ?>
        <?php if($success): ?><div class="success"><?php echo phpspecialchars($success); ?></div><?php endif; ?>
        <form method="POST">
          <div class="input-group"><label>Full Name</label><input type="text" name="name" placeholder="John Doe" required></div>
          <div class="input-group"><label>Email Address</label><input type="email" name="email" placeholder="hello@learnsmart.com" required></div>
          <div class="input-group"><label>Message</label><textarea name="message" rows="5" placeholder="How can we help you?" required></textarea></div>
          <button type="submit" name="send_message" class="btn">Send Message</button>
        </form>
      </div>
      
      <div class="contact-info">
        <h2>Contact Information</h2>
        <div class="info-detail">
          <div class="info-item"><div class="info-icon">📍</div><div><strong>Visit Us</strong><br>123 Learning Avenue, Tech Park<br>San Francisco, CA 94103</div></div>
          <div class="info-item"><div class="info-icon">📧</div><div><strong>Email Us</strong><br>support@learnsmart.com<br>hello@learnsmart.com</div></div>
          <div class="info-item"><div class="info-icon">📞</div><div><strong>Call Us</strong><br>+1 (555) 123-4567<br>Mon-Fri, 9AM - 6PM PST</div></div>
          <div class="info-item"><div class="info-icon">💬</div><div><strong>Live Chat</strong><br>Available 24/7 for premium members</div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>© 2026 LearnSmart — Personalized AI Learning Platform. All rights reserved.</p>
    <p style="margin-top: 8px;"><a href="about.php" style="color: #CCDDCC; text-decoration: none;">About</a> | <a href="contact.php" style="color: #CCDDCC; text-decoration: none;">Contact</a> | <a href="services.php" style="color: #CCDDCC; text-decoration: none;">Services</a> | <a href="privacy.php" style="color: #CCDDCC; text-decoration: none;">Privacy</a></p>
  </div>
</body>
 </html>