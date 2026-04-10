<?php
// ===============================================
// FILE: index.php (Main Homepage - PHP version)
// ===============================================
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnSmart | AI Personalized Learning</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', 'Inter', system-ui; background-color: #F9FBF9; color: #0A0F0C; line-height: 1.5; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
    .btn { display: inline-block; background-color: var(--dark-green); color: white; padding: 12px 28px; border-radius: 40px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: 0.2s; }
    .btn-outline { background: transparent; border: 2px solid var(--dark-green); color: var(--dark-green); }
    .btn-outline:hover { background: var(--dark-green); color: white; }
    .btn:hover { background-color: var(--accent-green); transform: translateY(-2px); }
    section { padding: 80px 0; border-bottom: 1px solid #E2E8E2; }
    h2 { font-size: 2.2rem; margin-bottom: 16px; color: var(--dark-green); }
    .grid-3 { display: flex; flex-wrap: wrap; gap: 32px; justify-content: center; margin-top: 40px; }
    .card { background: white; border-radius: 28px; padding: 32px 24px; text-align: center; box-shadow: 0 12px 28px rgba(0,0,0,0.05); flex: 1; min-width: 240px; border: 1px solid #e0e8e0; }
    .card img { width: 80px; height: 80px; object-fit: cover; border-radius: 50%; margin-bottom: 20px; }
    .hero { text-align: center; padding: 80px 0 60px; background: linear-gradient(135deg, #F0F6EF 0%, #FFFFFF 100%); }
    .hero h1 { font-size: 3.2rem; color: var(--dark-green); margin-bottom: 16px; }
    .hero-img { max-width: 70%; margin: 32px auto; border-radius: 32px; box-shadow: 0 20px 35px rgba(0,0,0,0.1); }
    .footer { background-color: var(--dark-green); color: #CCDDCC; text-align: center; padding: 32px 24px; margin-top: 40px; }
    .stats-grid { display: flex; justify-content: space-around; flex-wrap: wrap; gap: 30px; background: var(--light-mint); padding: 50px 20px; border-radius: 48px; }
    .stat-number { font-size: 2.8rem; font-weight: 800; color: var(--dark-green); }
    .testimonial-card { background: white; padding: 30px; border-radius: 28px; border-left: 8px solid var(--accent-green); }
    @media (max-width: 700px) { .navbar { flex-direction: column; gap: 12px; } .nav-links a { margin: 0 12px; } .hero h1 { font-size: 2.2rem; } }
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

  <main>
    <div class="hero">
      <div class="container">
        <h1>Personalized Learning</h1>
        <p style="font-size: 1.3rem; color: #2C4A2E;">Learn smarter with AI-powered recommendations</p>
        <img src="https://placehold.co/900x400/E6F0E8/1A3A24?text=Adaptive+Learning+Journey" alt="Learning illustration" class="hero-img" style="width:100%; max-width: 800px;">
        <div style="margin-top: 32px;">
          <a href="register.php" class="btn">Get Started Free</a>
          <a href="services.php" class="btn btn-outline" style="margin-left: 16px;">Explore Features</a>
        </div>
      </div>
    </div>

    <section>
      <div class="container">
        <h2 style="text-align: center;">Our Core Features</h2>
        <p style="text-align: center; color: #3A5A3E; max-width: 700px; margin: 0 auto 20px;">Smart tools designed to elevate your learning experience</p>
        <div class="grid-3">
          <div class="card"><img src="https://placehold.co/100x100/2A6E3A/FFFFFF?text=AI" alt="adaptive"><h3>Adaptive Learning</h3><p>Customized paths based on your pace and knowledge gaps.</p></div>
          <div class="card"><img src="https://placehold.co/100x100/1A3A24/FFFFFF?text=Track" alt="progress"><h3>Progress Tracking</h3><p>Visual dashboards and insights to monitor your growth.</p></div>
          <div class="card"><img src="https://placehold.co/100x100/0F2B14/FFFFFF?text=Smart" alt="recommendations"><h3>Smart Recommendations</h3><p>AI-driven course & resource suggestions for maximum impact.</p></div>
        </div>
      </div>
    </section>

    <section style="background-color: #F4F9F2;">
      <div class="container">
        <h2 style="text-align: center;">Impact in Numbers</h2>
        <div class="stats-grid">
          <div class="stat-item"><div class="stat-number">50K+</div><p>Active Learners</p></div>
          <div class="stat-item"><div class="stat-number">98%</div><p>Completion Rate</p></div>
          <div class="stat-item"><div class="stat-number">150+</div><p>Expert Courses</p></div>
          <div class="stat-item"><div class="stat-number">4.9</div><p>User Rating</p></div>
        </div>
      </div>
    </section>
  </main>

  <div class="footer">
    <p>© 2026 LearnSmart — Personalized AI Learning Platform. All rights reserved.</p>
    <p style="margin-top: 8px;"><a href="about.php" style="color: #CCDDCC; text-decoration: none;">About</a> | <a href="contact.php" style="color: #CCDDCC; text-decoration: none;">Contact</a> | <a href="services.php" style="color: #CCDDCC; text-decoration: none;">Services</a></p>
  </div>
</body>
</html>