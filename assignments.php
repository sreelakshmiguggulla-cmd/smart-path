<?php
// ===============================================
// FILE: assignments.php
// ===============================================
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
// Get assignments with user submission status
$stmt = $pdo->prepare("SELECT a.*, 
    COALESCE(ua.submission_status, 'pending') as user_status,
    ua.submitted_at
    FROM assignments a
    LEFT JOIN user_assignments ua ON a.id = ua.assignment_id AND ua.user_id = ?
    ORDER BY a.due_date ASC");
$stmt->execute([$user_id]);
$assignments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignments | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1000px; margin: 50px auto; padding: 0 24px; }
    table { width: 100%; background: white; border-radius: 28px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-collapse: collapse; }
    th, td { padding: 18px 16px; text-align: left; border-bottom: 1px solid #E2E8E2; }
    th { background: var(--dark-green); color: white; }
    .status { padding: 4px 12px; border-radius: 30px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
    .pending { background: #FFF3E0; color: #B76E00; }
    .submitted { background: #E0F2E5; color: var(--accent-green); }
    .btn-submit { background: var(--accent-green); color: white; padding: 6px 16px; border-radius: 30px; text-decoration: none; font-size: 0.8rem; display: inline-block; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green); margin-bottom: 24px;">My Assignments</h2>
    <table>
      <thead><tr><th>Course</th><th>Assignment</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach($assignments as $assignment): ?>
        <tr>
          <td><?php echo phpspecialchars($assignment['course_name']); ?></td>
          <td><?php echo phpspecialchars($assignment['assignment_title']); ?></td>
          <td><?php echo date('M d, Y', strtotime($assignment['due_date'])); ?></td>
          <td><span class="status <?php echo $assignment['user_status']; ?>"><?php echo ucfirst($assignment['user_status']); ?></span></td>
          <td><?php if($assignment['user_status'] == 'pending'): ?><a href="#" class="btn-submit">Submit</a><?php else: ?>✓ Done<?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div style="margin-top: 32px; background: #E6F0E8; padding: 24px; border-radius: 28px;"><h3>Upcoming Deadline</h3><p>Python Calculator App due soon. Start early to earn bonus points.</p></div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Stay on top of your tasks</p></div>
</body>
 </html>