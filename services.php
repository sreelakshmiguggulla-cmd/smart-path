<?php
// ===============================================
// FILE: services.php (Services overview page)
// ===============================================
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
    .hero-services { background: linear-gradient(135deg, var(--dark-green) 0%, #1A4A2A 100%); color: white; padding: 80px 0; text-align: center; margin-bottom: 60px; border-radius: 0 0 48px 48px; }
    .hero-services h1 { font-size: 3rem; margin-bottom: 16px; }
    .hero-services p { font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: 0 auto; }
    h2 { color: var(--dark-green); font-size: 2rem; margin-bottom: 16px; text-align: center; }
    .section-subtitle { text-align: center; color: #4A6A4E; max-width: 700px; margin: 0 auto 48px; font-size: 1.1rem; }
    .services-grid { display: flex; flex-wrap: wrap; gap: 32px; justify-content: center; margin: 48px 0; }
    .service-card { background: white; border-radius: 32px; padding: 40px 32px; flex: 1; min-width: 280px; max-width: 350px; text-align: center; box-shadow: 0 12px 28px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; transition: transform 0.3s, box-shadow 0.3s; }
    .service-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    .service-icon { width: 80px; height: 80px; background: var(--light-mint); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 2.5rem; }
    .service-card h3 { color: var(--dark-green); font-size: 1.5rem; margin-bottom: 16px; }
    .service-card p { color: #4A5568; line-height: 1.6; margin-bottom: 24px; }
    .service-feature { list-style: none; margin: 20px 0; text-align: left; }
    .service-feature li { padding: 8px 0; border-bottom: 1px solid #E2E8E2; display: flex; align-items: center; gap: 8px; }
    .btn-service { display: inline-block; background: var(--dark-green); color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-weight: 600; transition: 0.2s; margin-top: 16px; }
    .btn-service:hover { background: var(--accent-green); }
    .pricing-section { background: var(--light-mint); padding: 80px 0; margin: 60px 0; border-radius: 48px; }
    .pricing-grid { display: flex; flex-wrap: wrap; gap: 32px; justify-content: center; margin-top: 48px; }
    .pricing-card { background: white; border-radius: 32px; padding: 40px 32px; flex: 1; min-width: 280px; max-width: 350px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    .pricing-card.featured { border: 2px solid var(--accent-green); position: relative; }
    .popular-badge { background: var(--accent-green); color: white; padding: 6px 16px; border-radius: 40px; font-size: 0.8rem; font-weight: bold; display: inline-block; margin-bottom: 20px; }
    .price { font-size: 3rem; font-weight: 800; color: var(--dark-green); margin: 20px 0; }
    .price span { font-size: 1rem; font-weight: normal; color: #6B7280; }
    .pricing-features { list-style: none; margin: 24px 0; text-align: left; }
    .pricing-features li { padding: 8px 0; display: flex; align-items: center; gap: 8px; }
    .faq-grid { display: flex; flex-wrap: wrap; gap: 24px; margin: 48px 0; }
    .faq-item { background: white; border-radius: 24px; padding: 24px; flex: 1; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #E2E8E2; }
    .faq-item h4 { color: var(--dark-green); font-size: 1.2rem; margin-bottom: 12px; }
    .footer { background-color: var(--dark-green); color: #CCDDCC; text-align: center; padding: 32px 24px; margin-top: 60px; }
    @media (max-width: 768px) { .navbar { flex-direction: column; gap: 12px; } .nav-links a { margin: 0 12px; } .hero-services h1 { font-size: 2rem; } }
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

  <div class="hero-services">
    <div class="container">
      <h1>Our Learning Services</h1>
      <p>Comprehensive AI-powered tools designed for modern education, professional upskilling, and lifelong learning.</p>
    </div>
  </div>

  <div class="container">
    <h2>What We Offer</h2>
    <div class="section-subtitle">Explore our range of innovative learning solutions tailored to your needs</div>
    
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">🤖</div>
        <h3>Adaptive Course Engine</h3>
        <p>Real-time difficulty adjustment, personalized quizzes, and concept reinforcement based on your performance.</p>
        <ul class="service-feature">
          <li>✓ Personalized learning paths</li>
          <li>✓ Intelligent content sequencing</li>
          <li>✓ Real-time feedback loops</li>
        </ul>
        <a href="register.php" class="btn-service">Get Started</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon">📊</div>
        <h3>Progress Analytics</h3>
        <p>Detailed dashboards, performance insights, and weekly reports for learners, mentors, and institutions.</p>
        <ul class="service-feature">
          <li>✓ Visual progress tracking</li>
          <li>✓ Skill gap analysis</li>
          <li>✓ Custom report generation</li>
        </ul>
        <a href="register.php" class="btn-service">Learn More</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon">💡</div>
        <h3>Smart Mentor AI</h3>
        <p>24/7 AI tutor for instant doubt resolution, coding assistance, and personalized explanations.</p>
        <ul class="service-feature">
          <li>✓ Instant query resolution</li>
          <li>✓ Code debugging support</li>
          <li>✓ Concept simplification</li>
        </ul>
        <a href="register.php" class="btn-service">Try AI Mentor</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon">🏢</div>
        <h3>Corporate Training</h3>
        <p>Tailored learning paths for teams, skill gap analysis, enterprise reporting, and compliance tracking.</p>
        <ul class="service-feature">
          <li>✓ Team onboarding solutions</li>
          <li>✓ Custom course creation</li>
          <li>✓ Enterprise analytics dashboard</li>
        </ul>
        <a href="contact.php" class="btn-service">Contact Sales</a>
      </div>
    </div>
  </div>

  <div class="pricing-section">
    <div class="container">
      <h2>Simple, Transparent Pricing</h2>
      <div class="section-subtitle">Choose the plan that works best for your learning journey</div>
      
      <div class="pricing-grid">
        <div class="pricing-card">
          <h3>Free</h3>
          <div class="price">$0<span>/month</span></div>
          <ul class="pricing-features">
            <li>✓ Access to 10+ free courses</li>
            <li>✓ Basic progress tracking</li>
            <li>✓ Community support</li>
            <li>✓ Limited AI mentor queries</li>
          </ul>
          <a href="register.php" class="btn-service">Get Started</a>
        </div>
        
        <div class="pricing-card featured">
          <div class="popular-badge">Most Popular</div>
          <h3>Pro</h3>
          <div class="price">$29<span>/month</span></div>
          <ul class="pricing-features">
            <li>✓ Unlimited course access</li>
            <li>✓ Advanced progress analytics</li>
            <li>✓ Unlimited AI mentor</li>
            <li>✓ Certificate of completion</li>
            <li>✓ Priority support</li>
          </ul>
          <a href="register.php" class="btn-service">Start Pro Trial</a>
        </div>
        
        <div class="pricing-card">
          <h3>Enterprise</h3>
          <div class="price">Custom</div>
          <ul class="pricing-features">
            <li>✓ Custom learning paths</li>
            <li>✓ API access & integration</li>
            <li>✓ Dedicated account manager</li>
            <li>✓ SSO & compliance</li>
            <li>✓ On-site training options</li>
          </ul>
          <a href="contact.php" class="btn-service">Contact Us</a>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <h2>Frequently Asked Questions</h2>
    <div class="section-subtitle">Everything you need to know about our services</div>
    
    <div class="faq-grid">
      <div class="faq-item">
        <h4>How does adaptive learning work?</h4>
        <p>Our AI analyzes your performance, identifies knowledge gaps, and adjusts content difficulty in real-time to optimize your learning curve.</p>
      </div>
      <div class="faq-item">
        <h4>Can I get a certificate after completing courses?</h4>
        <p>Yes! Pro and Enterprise users receive verified certificates upon course completion, which you can share on LinkedIn or download as PDF.</p>
      </div>
      <div class="faq-item">
        <h4>Is there a free trial available?</h4>
        <p>Absolutely. We offer a 14-day free trial of the Pro plan with full access to all features. No credit card required.</p>
      </div>
      <div class="faq-item">
        <h4>Do you offer team discounts?</h4>
        <p>Yes, we provide special pricing for teams of 5 or more. Contact our sales team for a customized quote.</p>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>© 2026 LearnSmart — Personalized AI Learning Platform. All rights reserved.</p>
    <p style="margin-top: 8px;"><a href="about.php" style="color: #CCDDCC; text-decoration: none;">About</a> | <a href="contact.php" style="color: #CCDDCC; text-decoration: none;">Contact</a> | <a href="services.php" style="color: #CCDDCC; text-decoration: none;">Services</a> | <a href="privacy.php" style="color: #CCDDCC; text-decoration: none;">Privacy</a></p>
  </div>
</body>
</html>