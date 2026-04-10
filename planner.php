<?php
// ===============================================
// FILE: planner.php (Study Planner with database)
// ===============================================
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle adding task
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $day = $_POST['day'];
    $task_name = trim($_POST['task_name']);
    $task_time = trim($_POST['task_time']);
    if ($task_name && $task_time) {
        $stmt = $pdo->prepare("INSERT INTO study_plans (user_id, day_of_week, task_name, task_time) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $day, $task_name, $task_time]);
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM study_plans WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete'], $user_id]);
}

// Get user's tasks
$stmt = $pdo->prepare("SELECT * FROM study_plans WHERE user_id = ? ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();
$tasks_by_day = [];
foreach ($tasks as $task) {
    $tasks_by_day[$task['day_of_week']][] = $task;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Planner | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1100px; margin: 50px auto; padding: 0 24px; }
    .week-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px,1fr)); gap: 16px; margin: 32px 0; }
    .day-card { background: white; border-radius: 24px; padding: 20px 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid var(--accent-green); }
    .task-input { display: flex; gap: 12px; margin: 24px 0; flex-wrap: wrap; }
    .task-input input, .task-input select { padding: 12px; border-radius: 40px; border: 1px solid #CBD5C0; flex: 1; }
    .btn { background: var(--dark-green); color: white; padding: 12px 24px; border-radius: 40px; border: none; cursor: pointer; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
    .delete-link { color: #B91C1C; font-size: 0.7rem; text-decoration: none; margin-left: 8px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">Weekly Study Planner</h2>
    <p>Plan your learning sessions and stay consistent</p>
    
    <div class="week-grid">
      <?php $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']; ?>
      <?php foreach($days as $day): ?>
      <div class="day-card">
        <strong><?php echo $day; ?></strong>
        <ul style="margin-top:12px; list-style:none;">
          <?php if(isset($tasks_by_day[$day])): ?>
            <?php foreach($tasks_by_day[$day] as $task): ?>
              <li><?php echo phpspecialchars($task['task_name']); ?><br><small><?php echo phpspecialchars($task['task_time']); ?></small>
              <a href="?delete=<?php echo $task['id']; ?>" class="delete-link" onclick="return confirm('Delete task?')">✖</a></li>
            <?php endforeach; ?>
          <?php else: ?>
            <li><em>No tasks</em></li>
          <?php endif; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>

    <div style="background: white; border-radius: 28px; padding: 28px;">
      <h3>Add Custom Task</h3>
      <form method="POST" class="task-input">
        <input type="text" name="task_name" placeholder="Task name" required>
        <input type="text" name="task_time" placeholder="Time (e.g., 3:00 PM)" required>
        <select name="day">
          <?php foreach($days as $day): ?>
          <option><?php echo $day; ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="add_task" class="btn">Add Task</button>
      </form>
    </div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Plan, learn, succeed</p></div>
</body>
</html>