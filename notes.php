<?php
// ===============================================
// FILE: notes.php (with database CRUD operations)
// ===============================================
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle note creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_note'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if ($title && $content) {
        $stmt = $pdo->prepare("INSERT INTO user_notes (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $title, $content]);
    }
}

// Handle note deletion
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM user_notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete'], $user_id]);
}

// Fetch user notes
$stmt = $pdo->prepare("SELECT * FROM user_notes WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Notes | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1100px; margin: 50px auto; padding: 0 24px; }
    .notes-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 32px; }
    .note-card { background: white; border-radius: 24px; padding: 24px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-left: 6px solid var(--accent-green); }
    .btn { background: var(--dark-green); color: white; padding: 12px 28px; border-radius: 40px; border: none; cursor: pointer; font-weight: bold; }
    .btn-small { background: var(--dark-green); color: white; padding: 6px 16px; border-radius: 30px; text-decoration: none; font-size: 0.8rem; margin-left: 12px; display: inline-block; }
    .form-container { background: white; padding: 24px; border-radius: 28px; margin-top: 30px; display: none; }
    textarea, input[type="text"] { width: 100%; padding: 12px; border-radius: 24px; border: 1px solid #CBD5C0; margin: 8px 0; font-family: inherit; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.php">Home</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
  <div class="container">
    <div class="notes-header"><h2 style="color: var(--dark-green);">My Smart Notes</h2><button class="btn" onclick="toggleForm()">+ New Note</button></div>
    
    <div id="notesList">
      <?php foreach($notes as $note): ?>
      <div class="note-card">
        <strong><?php echo phpspecialchars($note['title']); ?></strong>
        <p><?php echo nl2br(phpspecialchars($note['content'])); ?></p>
        <small>Created: <?php echo date('M d, Y', strtotime($note['created_at'])); ?></small>
        <a href="?delete=<?php echo $note['id']; ?>" class="btn-small" onclick="return confirm('Delete this note?')">Delete</a>
      </div>
      <?php endforeach; ?>
      <?php if(empty($notes)): ?>
        <p style="text-align: center; padding: 40px;">No notes yet. Click "New Note" to get started.</p>
      <?php endif; ?>
    </div>

    <div id="newNoteForm" class="form-container">
      <h3>Create New Note</h3>
      <form method="POST">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="content" rows="4" placeholder="Write your note content here..." required></textarea>
        <button type="submit" name="save_note" class="btn">Save Note</button>
        <button type="button" class="btn" style="background:#aaa;" onclick="toggleForm()">Cancel</button>
      </form>
    </div>
  </div>
  <script>
    function toggleForm() {
      var form = document.getElementById('newNoteForm');
      form.style.display = form.style.display === 'none' || form.style.display === '' ? 'block' : 'none';
    }
  </script>
  <div class="footer"><p>© 2026 LearnSmart — Organize your knowledge</p></div>
</body>
</html>