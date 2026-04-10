<?php
// ===============================================
// FILE: certificates.php
// ===============================================
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM certificates WHERE user_id = ? ORDER BY issued_date DESC");
$stmt->execute([$user_id]);
$certificates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificates | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1000px; margin: 50px auto; padding: 0 24px; }
    .cert-card { background: white; border-radius: 28px; padding: 24px; margin-bottom: 24px; display: flex; gap: 24px; flex-wrap: wrap; align-items: center; box-shadow: 0 6px 14px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    .cert-icon { width: 80px; height: 80px; background: var(--light-mint); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
    .cert-details { flex: 1; }
    .btn-download { background: var(--dark-green); color: white; padding: 8px 24px; border-radius: 40px; text-decoration: none; display: inline-block; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">My Certificates & Achievements</h2>
    <p>Showcase your verified skills and course completions</p>
    <div style="margin-top: 32px;">
      <?php foreach($certificates as $cert): ?>
      <div class="cert-card">
        <div class="cert-icon">🏅</div>
        <div class="cert-details">
          <h3><?php echo phpspecialchars($cert['certificate_title']); ?></h3>
          <p>Issued: <?php echo date('F Y', strtotime($cert['issued_date'])); ?> | Credential ID: <?php echo phpspecialchars($cert['certificate_code']); ?></p>
        </div>
        <a href="#" class="btn-download">Download PDF</a>
      </div>
      <?php endforeach; ?>
      <?php if(empty($certificates)): ?>
        <p style="text-align: center; padding: 60px;">Complete courses to earn certificates!</p>
      <?php endif; ?>
    </div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Celebrate your learning journey</p></div>
</body>
</html>