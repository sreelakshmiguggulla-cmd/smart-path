<?php
// ===============================================
// FILE: profile.php (Professional User Profile & Account Management)
// Description: Complete user profile with settings, preferences, activity log, and security
// ===============================================
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=profile.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Handle profile update
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $new_fullname = trim($_POST['fullname']);
        $new_bio = trim($_POST['bio']);
        $new_phone = trim($_POST['phone']);
        $new_location = trim($_POST['location']);
        
        if (!empty($new_fullname)) {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ? WHERE id = ?");
            if ($stmt->execute([$new_fullname, $user_id])) {
                $_SESSION['user_name'] = $new_fullname;
                $success_message = 'Profile updated successfully!';
            } else {
                $error_message = 'Failed to update profile.';
            }
        }
    }
    
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if (password_verify($current_password, $user['password'])) {
            if ($new_password === $confirm_password && strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt2 = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt2->execute([$hashed_password, $user_id])) {
                    $success_message = 'Password changed successfully!';
                } else {
                    $error_message = 'Failed to change password.';
                }
            } else {
                $error_message = 'New password must match and be at least 6 characters.';
            }
        } else {
            $error_message = 'Current password is incorrect.';
        }
    }
}

// Fetch user stats and data
$stmt = $pdo->prepare("SELECT 
    COUNT(DISTINCT qr.id) as total_quizzes,
    AVG(qr.score) as avg_score,
    COUNT(DISTINCT un.id) as total_notes,
    (SELECT COUNT(*) FROM certificates WHERE user_id = ?) as certificates_count
    FROM users u
    LEFT JOIN quiz_results qr ON u.id = qr.user_id
    LEFT JOIN user_notes un ON u.id = un.user_id
    WHERE u.id = ?");
$stmt->execute([$user_id, $user_id]);
$stats = $stmt->fetch();

// Sample comprehensive user data (in production, fetch from database)
$user_profile = [
    'fullname' => $user_name,
    'email' => $user_email,
    'member_since' => '2026-01-15',
    'last_active' => '2026-04-08',
    'bio' => 'Passionate learner and aspiring data scientist. Love exploring new technologies and building real-world projects.',
    'phone' => '+1 (555) 123-4567',
    'location' => 'San Francisco, CA',
    'occupation' => 'Software Developer',
    'education' => 'Master\'s in Computer Science',
    'website' => 'https://learnsmart.com/portfolio',
    'github' => 'github.com/learnsmart_user',
    'linkedin' => 'linkedin.com/in/learnsmart',
    'avatar' => 'https://ui-avatars.com/api/?background=0F2B14&color=fff&size=128&name=' . urlencode($user_name)
];

// Learning preferences
$learning_preferences = [
    'preferred_categories' => ['Programming', 'Data Science', 'Web Development'],
    'learning_goal' => 'Career Advancement',
    'weekly_goal_hours' => 15,
    'notification_email' => true,
    'notification_reminders' => true,
    'language' => 'English',
    'difficulty_level' => 'Intermediate'
];

// Recent activity log
$recent_activity = [
    ['action' => 'Completed quiz "Python Basics"', 'score' => '85%', 'date' => '2026-04-07', 'xp' => 50],
    ['action' => 'Started course "Data Science & Machine Learning"', 'date' => '2026-04-06', 'xp' => 10],
    ['action' => 'Earned certificate "Python Programming"', 'date' => '2026-04-05', 'xp' => 100],
    ['action' => 'Submitted assignment "Web Development Project"', 'date' => '2026-04-04', 'xp' => 75],
    ['action' => 'Completed 5 lessons in JavaScript course', 'date' => '2026-04-03', 'xp' => 30],
    ['action' => 'Joined study group "AI Learning Circle"', 'date' => '2026-04-02', 'xp' => 20],
    ['action' => 'Left a review for "Full Stack Web Development"', 'date' => '2026-04-01', 'xp' => 15],
    ['action' => 'Reached 7-day learning streak', 'date' => '2026-03-31', 'xp' => 50],
];

// Connected accounts
$connected_accounts = [
    ['platform' => 'Google', 'connected' => true, 'email' => $user_email],
    ['platform' => 'GitHub', 'connected' => false, 'email' => ''],
    ['platform' => 'LinkedIn', 'connected' => false, 'email' => ''],
];

// Device sessions
$active_sessions = [
    ['device' => 'Chrome on Windows', 'location' => 'San Francisco, CA', 'last_active' => '2026-04-08 09:30 AM', 'current' => true],
    ['device' => 'Safari on iPhone', 'location' => 'San Francisco, CA', 'last_active' => '2026-04-07 08:15 PM', 'current' => false],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | LearnSmart - Account Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', 'Inter', system-ui; background: #F4F8F2; color: #0A0F0C; line-height: 1.5; }
        :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; --gold: #C9A03D; --danger: #DC2626; --warning: #F59E0B; }
        
        /* Navigation */
        .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; position: sticky; top: 0; z-index: 100; }
        .navbar h2 { color: white; font-size: 1.5rem; }
        .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; transition: 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: white; text-decoration: underline; }
        
        /* Container */
        .container { max-width: 1300px; margin: 0 auto; padding: 0 32px; }
        
        /* Profile Header */
        .profile-header { background: linear-gradient(135deg, var(--dark-green) 0%, #1A4A2A 100%); color: white; padding: 50px 0 30px; margin-bottom: 40px; }
        .profile-info { display: flex; align-items: center; gap: 32px; flex-wrap: wrap; }
        .avatar { width: 120px; height: 120px; border-radius: 50%; overflow: hidden; border: 4px solid white; box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .profile-details h1 { font-size: 2rem; margin-bottom: 8px; }
        .profile-details p { opacity: 0.9; margin-bottom: 4px; }
        .profile-badge { display: inline-block; background: rgba(255,255,255,0.2); padding: 6px 16px; border-radius: 30px; font-size: 0.8rem; margin-top: 12px; }
        
        /* Main Layout */
        .profile-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 32px; margin-bottom: 40px; }
        @media (max-width: 900px) { .profile-grid { grid-template-columns: 1fr; } }
        
        /* Cards */
        .card { background: white; border-radius: 28px; padding: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 32px; }
        .card h3 { color: var(--dark-green); font-size: 1.3rem; margin-bottom: 20px; border-left: 4px solid var(--accent-green); padding-left: 16px; }
        .card h4 { color: var(--dark-green); margin-bottom: 16px; font-size: 1.1rem; }
        
        /* Form Styles */
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #1A3A24; font-size: 0.9rem; }
        input, textarea, select { width: 100%; padding: 12px 16px; border: 1px solid #CBD5C0; border-radius: 28px; font-size: 0.95rem; font-family: inherit; transition: 0.2s; }
        input:focus, textarea:focus, select:focus { border-color: var(--accent-green); outline: none; box-shadow: 0 0 0 2px rgba(42,110,58,0.2); }
        textarea { resize: vertical; min-height: 80px; }
        .btn { background: var(--dark-green); color: white; border: none; padding: 12px 28px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: 0.2s; font-size: 0.95rem; }
        .btn:hover { background: var(--accent-green); transform: translateY(-2px); }
        .btn-danger { background: var(--danger); }
        .btn-danger:hover { background: #B91C1C; }
        .btn-outline { background: transparent; border: 2px solid var(--dark-green); color: var(--dark-green); }
        .btn-outline:hover { background: var(--dark-green); color: white; transform: translateY(-2px); }
        
        /* Stats Grid */
        .stats-mini { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-top: 16px; }
        .stat-mini-card { text-align: center; padding: 16px; background: var(--light-mint); border-radius: 20px; }
        .stat-mini-value { font-size: 1.8rem; font-weight: bold; color: var(--accent-green); }
        .stat-mini-label { font-size: 0.8rem; color: #5A6B5E; margin-top: 4px; }
        
        /* Activity List */
        .activity-item { display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid #E8EDE8; }
        .activity-info { flex: 1; }
        .activity-action { font-weight: 500; color: var(--dark-green); }
        .activity-date { font-size: 0.75rem; color: #8A9A8E; margin-top: 4px; }
        .activity-xp { background: var(--light-mint); padding: 4px 12px; border-radius: 30px; font-size: 0.75rem; font-weight: 600; color: var(--accent-green); }
        .activity-score { color: var(--gold); font-weight: 600; font-size: 0.85rem; }
        
        /* Connected Accounts */
        .connected-item { display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid #E8EDE8; }
        .connect-btn { background: var(--light-mint); border: none; padding: 6px 20px; border-radius: 30px; cursor: pointer; font-size: 0.8rem; }
        .connect-btn.connected { background: var(--accent-green); color: white; }
        
        /* Session Items */
        .session-item { display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid #E8EDE8; }
        .session-current { background: var(--accent-green); color: white; padding: 2px 10px; border-radius: 30px; font-size: 0.7rem; }
        
        /* Alert Messages */
        .alert-success { background: #D1FAE5; color: #065F46; padding: 14px 20px; border-radius: 28px; margin-bottom: 20px; }
        .alert-error { background: #FEE2E2; color: #B91C1C; padding: 14px 20px; border-radius: 28px; margin-bottom: 20px; }
        
        /* Tabs */
        .profile-tabs { display: flex; gap: 8px; margin-bottom: 24px; border-bottom: 2px solid #E8EDE8; }
        .tab-btn { background: none; border: none; padding: 12px 24px; font-size: 1rem; font-weight: 600; color: #6B7C6F; cursor: pointer; transition: 0.2s; }
        .tab-btn.active { color: var(--accent-green); border-bottom: 2px solid var(--accent-green); margin-bottom: -2px; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        /* Footer */
        .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 40px 32px; margin-top: 60px; }
        .footer a { color: #CCDDCC; text-decoration: none; margin: 0 12px; }
        .footer a:hover { color: white; }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; }
            .nav-links a { margin: 0 12px; }
            .container { padding: 0 20px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>LearnSmart</h2>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="courses.php">Courses</a>
            <a href="progress.php">Progress</a>
            <a href="profile.php" class="active">Profile</a>
            <a href="contact.php">Contact</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="profile-header">
        <div class="container">
            <div class="profile-info">
                <div class="avatar">
                    <img src="<?php echo $user_profile['avatar']; ?>" alt="Profile Avatar">
                </div>
                <div class="profile-details">
                    <h1><?php echo htmlspecialchars($user_profile['fullname']); ?></h1>
                    <p>📧 <?php echo htmlspecialchars($user_profile['email']); ?></p>
                    <p>📍 <?php echo htmlspecialchars($user_profile['location']); ?></p>
                    <span class="profile-badge">⭐ Member since <?php echo date('F Y', strtotime($user_profile['member_since'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Alert Messages -->
        <?php if($success_message): ?>
            <div class="alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        <?php if($error_message): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Profile Tabs -->
        <div class="profile-tabs">
            <button class="tab-btn active" onclick="showTab('profile')">Profile Information</button>
            <button class="tab-btn" onclick="showTab('security')">Security & Privacy</button>
            <button class="tab-btn" onclick="showTab('activity')">Activity History</button>
            <button class="tab-btn" onclick="showTab('preferences')">Preferences</button>
        </div>

        <div class="profile-grid">
            <!-- Left Column - Stats & Quick Info -->
            <div>
                <!-- Quick Stats -->
                <div class="card">
                    <h3>Learning Statistics</h3>
                    <div class="stats-mini">
                        <div class="stat-mini-card"><div class="stat-mini-value"><?php echo $stats['total_quizzes'] ?? 0; ?></div><div class="stat-mini-label">Quizzes Taken</div></div>
                        <div class="stat-mini-card"><div class="stat-mini-value"><?php echo round($stats['avg_score'] ?? 0); ?>%</div><div class="stat-mini-label">Avg. Score</div></div>
                        <div class="stat-mini-card"><div class="stat-mini-value"><?php echo $stats['total_notes'] ?? 0; ?></div><div class="stat-mini-label">Notes Saved</div></div>
                        <div class="stat-mini-card"><div class="stat-mini-value"><?php echo $stats['certificates_count'] ?? 0; ?></div><div class="stat-mini-label">Certificates</div></div>
                    </div>
                </div>

                <!-- Connected Accounts -->
                <div class="card">
                    <h3>Connected Accounts</h3>
                    <?php foreach($connected_accounts as $account): ?>
                    <div class="connected-item">
                        <span><strong><?php echo $account['platform']; ?></strong><br><small><?php echo $account['connected'] ? $account['email'] : 'Not connected'; ?></small></span>
                        <button class="connect-btn <?php echo $account['connected'] ? 'connected' : ''; ?>"><?php echo $account['connected'] ? 'Connected' : 'Connect'; ?></button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Active Sessions -->
                <div class="card">
                    <h3>Active Sessions</h3>
                    <?php foreach($active_sessions as $session): ?>
                    <div class="session-item">
                        <div>
                            <strong><?php echo htmlspecialchars($session['device']); ?></strong>
                            <div style="font-size: 0.75rem; color: #8A9A8E;"><?php echo $session['location']; ?> • Last active: <?php echo $session['last_active']; ?></div>
                        </div>
                        <?php if($session['current']): ?>
                            <span class="session-current">Current</span>
                        <?php else: ?>
                            <button class="connect-btn" style="background: #FEE2E2; color: #B91C1C;">Revoke</button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column - Tab Content -->
            <div>
                <!-- Tab 1: Profile Information -->
                <div id="profile-tab" class="tab-content active">
                    <div class="card">
                        <h3>Personal Information</h3>
                        <form method="POST">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user_profile['fullname']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="<?php echo htmlspecialchars($user_profile['email']); ?>" disabled style="background: #F0F4F0;">
                                <small style="color: #8A9A8E;">Email cannot be changed. Contact support for assistance.</small>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user_profile['phone']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" value="<?php echo htmlspecialchars($user_profile['location']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Bio</label>
                                <textarea name="bio"><?php echo htmlspecialchars($user_profile['bio']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Occupation</label>
                                <input type="text" name="occupation" value="<?php echo htmlspecialchars($user_profile['occupation']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Education</label>
                                <input type="text" name="education" value="<?php echo htmlspecialchars($user_profile['education']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Website / Portfolio</label>
                                <input type="url" name="website" value="<?php echo htmlspecialchars($user_profile['website']); ?>">
                            </div>
                            <button type="submit" name="update_profile" class="btn">Save Changes</button>
                        </form>
                    </div>

                    <!-- Social Links -->
                    <div class="card">
                        <h3>Social Profiles</h3>
                        <div class="form-group">
                            <label>GitHub</label>
                            <input type="url" value="<?php echo htmlspecialchars($user_profile['github']); ?>" placeholder="https://github.com/username">
                        </div>
                        <div class="form-group">
                            <label>LinkedIn</label>
                            <input type="url" value="<?php echo htmlspecialchars($user_profile['linkedin']); ?>" placeholder="https://linkedin.com/in/username">
                        </div>
                        <button class="btn btn-outline">Update Social Links</button>
                    </div>
                </div>

                <!-- Tab 2: Security & Privacy -->
                <div id="security-tab" class="tab-content">
                    <div class="card">
                        <h3>Change Password</h3>
                        <form method="POST">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" name="current_password" required>
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="new_password" required>
                                <small style="color: #8A9A8E;">Minimum 6 characters</small>
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <input type="password" name="confirm_password" required>
                            </div>
                            <button type="submit" name="change_password" class="btn">Update Password</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3>Two-Factor Authentication</h3>
                        <p style="margin-bottom: 16px; color: #5A6B5E;">Add an extra layer of security to your account by enabling two-factor authentication.</p>
                        <button class="btn btn-outline">Enable 2FA</button>
                    </div>

                    <div class="card">
                        <h3>Data Export & Deletion</h3>
                        <p style="margin-bottom: 16px; color: #5A6B5E;">Download your data or permanently delete your account.</p>
                        <button class="btn btn-outline" style="margin-right: 12px;">Download Data</button>
                        <button class="btn btn-danger">Delete Account</button>
                    </div>
                </div>

                <!-- Tab 3: Activity History -->
                <div id="activity-tab" class="tab-content">
                    <div class="card">
                        <h3>Recent Activity</h3>
                        <?php foreach($recent_activity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-info">
                                <div class="activity-action"><?php echo htmlspecialchars($activity['action']); ?></div>
                                <div class="activity-date"><?php echo date('M d, Y', strtotime($activity['date'])); ?></div>
                            </div>
                            <div>
                                <?php if(isset($activity['score'])): ?>
                                    <div class="activity-score">Score: <?php echo $activity['score']; ?></div>
                                <?php endif; ?>
                                <div class="activity-xp">+<?php echo $activity['xp']; ?> XP</div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tab 4: Learning Preferences -->
                <div id="preferences-tab" class="tab-content">
                    <div class="card">
                        <h3>Learning Preferences</h3>
                        <div class="form-group">
                            <label>Preferred Learning Categories</label>
                            <select multiple style="height: 100px;">
                                <option selected>Programming</option>
                                <option selected>Data Science</option>
                                <option selected>Web Development</option>
                                <option>Artificial Intelligence</option>
                                <option>Cybersecurity</option>
                                <option>Cloud Computing</option>
                            </select>
                            <small>Hold Ctrl/Cmd to select multiple</small>
                        </div>
                        <div class="form-group">
                            <label>Learning Goal</label>
                            <select>
                                <option selected>Career Advancement</option>
                                <option>Skill Development</option>
                                <option>Academic Support</option>
                                <option>Personal Interest</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Weekly Learning Goal (hours)</label>
                            <input type="number" value="15" min="1" max="40">
                        </div>
                        <div class="form-group">
                            <label>Preferred Difficulty Level</label>
                            <select>
                                <option>Beginner</option>
                                <option selected>Intermediate</option>
                                <option>Advanced</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Language</label>
                            <select>
                                <option selected>English</option>
                                <option>Spanish</option>
                                <option>French</option>
                                <option>German</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Notification Preferences</label>
                            <div style="display: flex; gap: 20px; margin-top: 8px;">
                                <label style="display: flex; align-items: center; gap: 8px;"><input type="checkbox" checked> Email Updates</label>
                                <label style="display: flex; align-items: center; gap: 8px;"><input type="checkbox" checked> Learning Reminders</label>
                                <label style="display: flex; align-items: center; gap: 8px;"><input type="checkbox"> Weekly Digest</label>
                            </div>
                        </div>
                        <button class="btn">Save Preferences</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© 2026 LearnSmart — Professional Learning Platform</p>
        <p style="margin-top: 12px;">
            <a href="about.php">About Us</a> | 
            <a href="courses.php">All Courses</a> | 
            <a href="progress.php">Progress Tracker</a> | 
            <a href="profile.php">Profile</a> | 
            <a href="contact.php">Contact</a>
        </p>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            // Add active class to clicked button
            event.target.classList.add('active');
        }
    </script>
</body>
</html>