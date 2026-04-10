<?php
// ===============================================
// FILE: leaderboard.php
// ===============================================
require_once 'config/database.php';

// Get top users from leaderboard_scores
$stmt = $pdo->prepare("SELECT u.fullname, ls.xp_points 
    FROM leaderboard_scores ls 
    JOIN users u ON ls.user_id = u.id 
    WHERE ls.month_year = DATE_FORMAT(NOW(), '%Y-%m')
    ORDER BY ls.xp_points DESC 
    LIMIT 10");
$stmt->execute();
$leaders = $stmt->fetchAll();

// Get current user's rank
if (isset($_SESSION['user_id'])) {
    $stmt2 = $pdo->prepare("SELECT COUNT(*) + 1 as rank FROM leaderboard_scores WHERE xp_points > (SELECT xp_points FROM leaderboard_scores WHERE user_id = ? AND month_year = DATE_FORMAT(NOW(), '%Y-%m'))");
    $stmt2->execute([$_SESSION['user_id']]);
    $user_rank = $stmt2->fetch()['rank'] ?? 'N/A';
    
    $stmt3 = $pdo->prepare("SELECT xp_points FROM leaderboard_scores WHERE user_id = ? AND month_year = DATE_FORMAT(NOW(), '%Y-%m')");
    $stmt3->execute([$_SESSION['user_id']]);
    $user_points = $stmt3->fetch()['xp_points'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leaderboard | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --gold: #C9A03D; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 900px; margin: 50px auto; padding: 0 24px; }
    .rank-card { background: white; border-radius: 28px; padding: 20px 28px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .rank-number { font-size: 1.6rem; font-weight: bold; width: 60px; color: var(--dark-green); }
    .rank-name { flex: 2; font-weight: 600; }
    .rank-score { font-weight: bold; color: var(--accent-green); }
    .top-1 { background: linear-gradient(135deg, #FFF8E7, white); border-left: 6px solid var(--gold); }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">Global Leaderboard</h2>
    <p>Top performers this month based on quiz scores and course completions</p>
    <div style="margin: 30px 0;">
      <?php $rank = 1; foreach($leaders as $leader): ?>
      <div class="rank-card <?php echo $rank == 1 ? 'top-1' : ''; ?>">
        <div class="rank-number">#<?php echo $rank++; ?></div>
        <div class="rank-name"><?php echo phpspecialchars($leader['fullname']); ?></div>
        <div class="rank-score"><?php echo number_format($leader['xp_points']); ?> XP</div>
      </div>
      <?php endforeach; ?>
      <?php if(isset($_SESSION['user_id'])): ?>
      <div class="rank-card"><div class="rank-number">#<?php echo $user_rank; ?></div><div class="rank-name">You (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</div><div class="rank-score"><?php echo number_format($user_points); ?> XP</div></div>
      <?php endif; ?>
    </div>
    <div style="background: #E6F0E8; border-radius: 28px; padding: 24px; text-align: center;"><p>Complete 3 more quizzes to climb the leaderboard</p><a href="quiz.php" style="background: var(--dark-green); color: white; padding: 8px 24px; border-radius: 40px; text-decoration: none; display: inline-block;">Take a Quiz</a></div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Compete and excel</p></div>
</body>
</html>