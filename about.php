<?php
// ===============================================
// FILE: about.php (Complete About page)
// ===============================================
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; margin: 0; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 1200px; margin: 60px auto; padding: 0 24px; }
    h1 { color: var(--dark-green); font-size: 2.8rem; margin-bottom: 16px; }
    .about-grid { display: flex; gap: 50px; flex-wrap: wrap; margin-top: 40px; }
    .about-text { flex: 2; }
    .about-text h3 { color: var(--dark-green); margin: 24px 0 12px 0; font-size: 1.5rem; }
    .about-text p { line-height: 1.7; color: #2C3E2F; margin-bottom: 16px; }
    .about-image { flex: 1; }
    .about-image img { width: 100%; border-radius: 32px; box-shadow: 0 20px 35px rgba(0,0,0,0.1); }
    .values-list { display: flex; flex-wrap: wrap; gap: 20px; margin: 30px 0; }
    .value-card { background: white; padding: 20px; border-radius: 24px; flex: 1; min-width: 180px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    .value-card h4 { color: var(--dark-green); margin-bottom: 8px; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 32px; margin-top: 60px; }
    .footer a { color: #CCDDCC; text-decoration: none; margin: 0 8px; }
    .footer a:hover { color: white; }
    @media (max-width: 768px) { .navbar { flex-direction: column; gap: 12px; } .nav-links a { margin: 0 12px; } }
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
    <h1>About LearnSmart</h1>
    <p style="font-size: 1.2rem; color: #3A5A3E; max-width: 800px;">We believe education should adapt to each learner, not the other way around.</p>
    
    <div class="about-grid">
      <div class="about-text">
        <h3>Our Mission</h3>
        <p>To democratize personalized education using artificial intelligence. Since 2026, LearnSmart has empowered over 50,000 students worldwide with custom learning pathways, real-time feedback, and smart content recommendations.</p>
        
        <h3>The Story</h3>
        <p>Founded by educators and AI researchers, LearnSmart bridges the gap between one-size-fits-all courses and true adaptive learning. Our platform analyzes strengths, weaknesses, and learning styles to craft unique journeys for every student.</p>
        
        <h3>Our Core Values</h3>
        <div class="values-list">
          <div class="value-card"><h4>Innovation</h4><p>Cutting-edge AI technology</p></div>
          <div class="value-card"><h4>Accessibility</h4><p>Learning for everyone</p></div>
          <div class="value-card"><h4>Excellence</h4><p>Quality content & support</p></div>
        </div>
      </div>
      <div class="about-image">
        <img src="https://placehold.co/500x400/1A3A24/FFFFFF?text=Team+Learning" alt="Team learning together">
      </div>
    </div>
  </div>

  <div class="footer">
    <p>© 2026 LearnSmart — Built for future learners</p>
    <p style="margin-top: 8px;"><a href="about.php">About</a> | <a href="contact.php">Contact</a> | <a href="services.php">Services</a> | <a href="privacy.php">Privacy Policy</a></p>
  </div>
</body>
</html>