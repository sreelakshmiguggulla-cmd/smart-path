<?php
// ===============================================
// FILE: quiz.php (with database saving functionality)
// ===============================================
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$score = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    $answers = ['q1' => 'a', 'q2' => 'b', 'q3' => 'b', 'q4' => 'b', 'q5' => 'b'];
    $score = 0;
    for ($i = 1; $i <= 5; $i++) {
        if (isset($_POST["q$i"]) && $_POST["q$i"] === $answers["q$i"]) {
            $score++;
        }
    }
    // Save to database
    $stmt = $pdo->prepare("INSERT INTO quiz_results (user_id, quiz_title, score, total_questions) VALUES (?, 'Python Basics', ?, 5)");
    $stmt->execute([$user_id, $score]);
    
    // Update progress
    $stmt2 = $pdo->prepare("UPDATE user_progress SET overall_progress = LEAST(100, overall_progress + 5) WHERE user_id = ?");
    $stmt2->execute([$user_id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 800px; margin: 50px auto; background: white; padding: 40px; border-radius: 32px; box-shadow: 0 12px 28px rgba(0,0,0,0.05); }
    .question { margin-bottom: 32px; padding-bottom: 20px; border-bottom: 1px solid #E2E8E2; }
    .question h3 { color: var(--dark-green); margin-bottom: 16px; }
    .option { margin: 12px 0; display: flex; align-items: center; gap: 12px; }
    .btn { background: var(--dark-green); color: white; padding: 14px 32px; border-radius: 40px; border: none; font-weight: bold; font-size: 1rem; cursor: pointer; margin-top: 20px; }
    .result { margin-top: 30px; padding: 20px; background: #E6F0E8; border-radius: 28px; text-align: center; }
    .score-text { font-size: 1.8rem; font-weight: bold; color: var(--dark-green); }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">Knowledge Check: Python Basics</h2>
    <p>Test your understanding. Select the best answer for each question.</p>
    <form method="POST">
      <div class="question"><h3>1. What is the correct way to create a function in Python?</h3><div class="option"><input type="radio" name="q1" value="a" required> <label>def myFunction():</label></div><div class="option"><input type="radio" name="q1" value="b"> <label>function myFunction():</label></div><div class="option"><input type="radio" name="q1" value="c"> <label>create myFunction():</label></div></div>
      <div class="question"><h3>2. Which data type is used to store a sequence of immutable items?</h3><div class="option"><input type="radio" name="q2" value="a"> <label>List</label></div><div class="option"><input type="radio" name="q2" value="b"> <label>Tuple</label></div><div class="option"><input type="radio" name="q2" value="c"> <label>Dictionary</label></div></div>
      <div class="question"><h3>3. What does the print function do?</h3><div class="option"><input type="radio" name="q3" value="a"> <label>Reads user input</label></div><div class="option"><input type="radio" name="q3" value="b"> <label>Outputs text to console</label></div><div class="option"><input type="radio" name="q3" value="c"> <label>Opens a file</label></div></div>
      <div class="question"><h3>4. Which symbol is used for single-line comments in Python?</h3><div class="option"><input type="radio" name="q4" value="a"> <label>//</label></div><div class="option"><input type="radio" name="q4" value="b"> <label>#</label></div><div class="option"><input type="radio" name="q4" value="c"> <label>/* */</label></div></div>
      <div class="question"><h3>5. What is the output of: print(2 ** 3)</h3><div class="option"><input type="radio" name="q5" value="a"> <label>6</label></div><div class="option"><input type="radio" name="q5" value="b"> <label>8</label></div><div class="option"><input type="radio" name="q5" value="c"> <label>9</label></div></div>
      <button type="submit" name="submit_quiz" class="btn">Submit Quiz</button>
    </form>
    <?php if ($score !== null): ?>
    <div class="result">
      <div class="score-text">Your Score: <?php echo $score; ?> / 5</div>
      <p><?php echo $score == 5 ? 'Excellent! Mastery achieved.' : ($score >= 3 ? 'Good work! Review the incorrect answers to improve.' : 'Keep practicing. Review the material and try again.'); ?></p>
      <a href="dashboard.php" style="color: var(--accent-green);">Back to Dashboard</a>
    </div>
    <?php endif; ?>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Quiz to reinforce learning</p></div>
</body>
</html>