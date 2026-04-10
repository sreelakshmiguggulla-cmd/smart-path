<?php
// ===============================================
// FILE: progress.php (Professional Learning Analytics & Progress Tracking)
// Description: Complete progress dashboard with charts, milestones, skill mastery, and detailed analytics
// ===============================================
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=progress.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch user progress from database (or use sample data)
// In production, these would come from actual database queries

// Sample comprehensive progress data - represents user's learning journey
$user_progress_data = [
    'overall' => 68,
    'total_hours_learned' => 142,
    'total_minutes' => 8520,
    'total_quizzes_taken' => 24,
    'average_quiz_score' => 78,
    'streak_days' => 12,
    'badges_earned' => 8,
    'certificates_earned' => 3,
    'courses_enrolled' => 6,
    'courses_completed' => 2,
    'courses_in_progress' => 4,
    'current_streak' => 12,
    'longest_streak' => 21,
    'total_xp' => 2845,
    'rank' => 12,
    'rank_percentile' => 87,
    'weekly_goal' => 5,
    'weekly_progress' => 3,
    'monthly_goal' => 20,
    'monthly_progress' => 14,
    'total_reviews' => 8,
    'helpful_votes' => 42,
    'study_partners' => 5,
];

// Detailed course progress with metrics
$courses_progress = [
    [
        'id' => 1,
        'name' => 'Complete Python Programming Bootcamp',
        'progress' => 75,
        'completed_lessons' => 117,
        'total_lessons' => 156,
        'quiz_scores' => [85, 78, 92, 88, 90],
        'time_spent' => 28,
        'time_spent_hours' => 28,
        'status' => 'in_progress',
        'last_accessed' => '2026-04-07',
        'category' => 'programming',
        'start_date' => '2026-02-01',
        'estimated_completion' => '2026-04-25',
        'instructor' => 'Dr. Sarah Johnson',
        'difficulty' => 'Intermediate'
    ],
    [
        'id' => 2,
        'name' => 'Full Stack Web Development',
        'progress' => 45,
        'completed_lessons' => 144,
        'total_lessons' => 320,
        'quiz_scores' => [72, 80, 68, 75],
        'time_spent' => 52,
        'time_spent_hours' => 52,
        'status' => 'in_progress',
        'last_accessed' => '2026-04-06',
        'category' => 'web',
        'start_date' => '2026-01-15',
        'estimated_completion' => '2026-05-30',
        'instructor' => 'Michael Chen',
        'difficulty' => 'Advanced'
    ],
    [
        'id' => 3,
        'name' => 'Data Science & Machine Learning',
        'progress' => 30,
        'completed_lessons' => 63,
        'total_lessons' => 210,
        'quiz_scores' => [90, 85, 88],
        'time_spent' => 24,
        'time_spent_hours' => 24,
        'status' => 'in_progress',
        'last_accessed' => '2026-04-05',
        'category' => 'data-science',
        'start_date' => '2026-03-01',
        'estimated_completion' => '2026-06-15',
        'instructor' => 'Prof. Emily Rodriguez',
        'difficulty' => 'Advanced'
    ],
    [
        'id' => 4,
        'name' => 'Advanced Mathematics for AI',
        'progress' => 60,
        'completed_lessons' => 87,
        'total_lessons' => 145,
        'quiz_scores' => [82, 79, 88, 91, 85, 87],
        'time_spent' => 35,
        'time_spent_hours' => 35,
        'status' => 'in_progress',
        'last_accessed' => '2026-04-08',
        'category' => 'mathematics',
        'start_date' => '2026-02-10',
        'estimated_completion' => '2026-04-20',
        'instructor' => 'Dr. James Wilson',
        'difficulty' => 'Advanced'
    ],
    [
        'id' => 5,
        'name' => 'JavaScript: The Complete Guide',
        'progress' => 100,
        'completed_lessons' => 180,
        'total_lessons' => 180,
        'quiz_scores' => [95, 88, 92, 94, 96, 98],
        'time_spent' => 42,
        'time_spent_hours' => 42,
        'status' => 'completed',
        'last_accessed' => '2026-03-20',
        'category' => 'programming',
        'start_date' => '2025-12-01',
        'completed_date' => '2026-03-20',
        'instructor' => 'David Kim',
        'difficulty' => 'Intermediate'
    ],
    [
        'id' => 6,
        'name' => 'Database Design & SQL Mastery',
        'progress' => 100,
        'completed_lessons' => 98,
        'total_lessons' => 98,
        'quiz_scores' => [88, 92, 86, 90, 94],
        'time_spent' => 32,
        'time_spent_hours' => 32,
        'status' => 'completed',
        'last_accessed' => '2026-03-25',
        'category' => 'data-science',
        'start_date' => '2026-01-05',
        'completed_date' => '2026-03-25',
        'instructor' => 'Lisa Wang',
        'difficulty' => 'Intermediate'
    ]
];

// Weekly activity data (minutes spent per day for last 4 weeks)
$weekly_activity = [
    'current_week' => ['Mon' => 145, 'Tue' => 210, 'Wed' => 180, 'Thu' => 225, 'Fri' => 195, 'Sat' => 85, 'Sun' => 60],
    'week_1' => ['Mon' => 120, 'Tue' => 180, 'Wed' => 160, 'Thu' => 190, 'Fri' => 170, 'Sat' => 75, 'Sun' => 50],
    'week_2' => ['Mon' => 100, 'Tue' => 150, 'Wed' => 140, 'Thu' => 160, 'Fri' => 145, 'Sat' => 60, 'Sun' => 40],
    'week_3' => ['Mon' => 80, 'Tue' => 120, 'Wed' => 110, 'Thu' => 130, 'Fri' => 120, 'Sat' => 45, 'Sun' => 30],
];

// Monthly progress data for chart
$monthly_progress = [
    'Jan' => 15,
    'Feb' => 28,
    'Mar' => 42,
    'Apr' => 55,
    'May' => 0,
    'Jun' => 0,
    'Jul' => 0,
    'Aug' => 0,
    'Sep' => 0,
    'Oct' => 0,
    'Nov' => 0,
    'Dec' => 0
];

// Skill mastery data with levels
$skill_mastery = [
    ['name' => 'Python', 'percent' => 78, 'level' => 'Intermediate', 'quizzes_passed' => 5, 'projects' => 3],
    ['name' => 'JavaScript', 'percent' => 92, 'level' => 'Advanced', 'quizzes_passed' => 6, 'projects' => 4],
    ['name' => 'SQL', 'percent' => 85, 'level' => 'Intermediate', 'quizzes_passed' => 4, 'projects' => 2],
    ['name' => 'React', 'percent' => 65, 'level' => 'Beginner', 'quizzes_passed' => 3, 'projects' => 1],
    ['name' => 'Data Analysis', 'percent' => 58, 'level' => 'Beginner', 'quizzes_passed' => 3, 'projects' => 1],
    ['name' => 'Machine Learning', 'percent' => 42, 'level' => 'Beginner', 'quizzes_passed' => 2, 'projects' => 0],
    ['name' => 'Algorithms', 'percent' => 71, 'level' => 'Intermediate', 'quizzes_passed' => 4, 'projects' => 2],
    ['name' => 'Web Design', 'percent' => 88, 'level' => 'Advanced', 'quizzes_passed' => 5, 'projects' => 3],
    ['name' => 'HTML/CSS', 'percent' => 95, 'level' => 'Advanced', 'quizzes_passed' => 6, 'projects' => 4],
    ['name' => 'Node.js', 'percent' => 55, 'level' => 'Beginner', 'quizzes_passed' => 2, 'projects' => 1],
];

// Upcoming milestones
$upcoming_milestones = [
    ['name' => 'Complete Python Module 8', 'days_left' => 2, 'reward' => '200 XP', 'progress' => 75, 'type' => 'module'],
    ['name' => '50% completion in Data Science', 'days_left' => 5, 'reward' => 'Python Badge', 'progress' => 30, 'type' => 'milestone'],
    ['name' => '7-day learning streak', 'days_left' => 3, 'reward' => '150 XP', 'progress' => 4, 'type' => 'streak'],
    ['name' => 'Submit Web Dev Project', 'days_left' => 1, 'reward' => '300 XP', 'progress' => 80, 'type' => 'assignment'],
    ['name' => 'Complete 10 quizzes', 'days_left' => 4, 'reward' => 'Quiz Master Badge', 'progress' => 8, 'type' => 'achievement']
];

// Recent achievements
$recent_achievements = [
    ['name' => 'Quick Learner', 'description' => 'Completed 10 lessons in one day', 'date' => '2026-04-05', 'xp' => 100, 'icon' => '⚡'],
    ['name' => 'Quiz Master', 'description' => 'Scored 95% on JavaScript quiz', 'date' => '2026-04-03', 'xp' => 75, 'icon' => '📝'],
    ['name' => 'Consistency King', 'description' => '10 day learning streak', 'date' => '2026-04-01', 'xp' => 150, 'icon' => '🔥'],
    ['name' => 'Code Warrior', 'description' => 'Completed 50 coding challenges', 'date' => '2026-03-28', 'xp' => 200, 'icon' => '💻'],
    ['name' => 'First Certificate', 'description' => 'Earned Python certificate', 'date' => '2026-03-20', 'xp' => 500, 'icon' => '🏆']
];

// Learning insights
$learning_insights = [
    ['title' => 'Peak Performance Time', 'value' => '10:00 AM - 2:00 PM', 'description' => 'You score 25% higher on quizzes during these hours', 'trend' => 'up'],
    ['title' => 'Best Learning Day', 'value' => 'Thursday', 'description' => 'You study 40% more on Thursdays', 'trend' => 'up'],
    ['title' => 'Completion Rate', 'value' => '88%', 'description' => 'Higher than 78% of learners', 'trend' => 'up'],
    ['title' => 'Average Session', 'value' => '47 min', 'description' => 'Optimal focus duration', 'trend' => 'stable']
];

// Recommended next steps
$recommendations = [
    ['type' => 'course', 'name' => 'Machine Learning A-Z', 'reason' => 'Based on your Python progress', 'priority' => 'high'],
    ['type' => 'quiz', 'name' => 'Data Structures Quiz', 'reason' => 'Time to test your knowledge', 'priority' => 'medium'],
    ['type' => 'project', 'name' => 'Build a Portfolio Website', 'reason' => 'Apply your web dev skills', 'priority' => 'high'],
    ['type' => 'community', 'name' => 'Join AI Study Group', 'reason' => 'Learn with peers', 'priority' => 'low']
];

// Calculate weekly trend
$current_week_total = array_sum($weekly_activity['current_week']);
$last_week_total = array_sum($weekly_activity['week_1']);
$weekly_trend = round((($current_week_total - $last_week_total) / $last_week_total) * 100);

// Calculate XP needed for next level
$next_level_xp = 3000;
$current_xp = $user_progress_data['total_xp'];
$xp_needed = $next_level_xp - $current_xp;
$xp_progress_percent = ($current_xp / $next_level_xp) * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Tracker | LearnSmart - Advanced Learning Analytics</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', 'Inter', system-ui; background: #F4F8F2; color: #0A0F0C; line-height: 1.5; }
        :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; --gold: #C9A03D; --danger: #DC2626; --warning: #F59E0B; --info: #3B82F6; }
        
        /* Navigation */
        .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; position: sticky; top: 0; z-index: 100; }
        .navbar h2 { color: white; font-size: 1.5rem; }
        .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; transition: 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: white; text-decoration: underline; }
        
        /* Container */
        .container { max-width: 1400px; margin: 0 auto; padding: 0 32px; }
        
        /* Hero Section */
        .progress-hero { background: linear-gradient(135deg, var(--dark-green) 0%, #1A4A2A 100%); color: white; padding: 50px 0; margin-bottom: 40px; }
        .progress-hero h1 { font-size: 2.5rem; margin-bottom: 12px; }
        .progress-hero p { font-size: 1.1rem; opacity: 0.9; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: white; border-radius: 24px; padding: 24px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-value { font-size: 2.5rem; font-weight: bold; color: var(--accent-green); margin-bottom: 8px; }
        .stat-label { color: #5A6B5E; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }
        .stat-icon { font-size: 2rem; margin-bottom: 12px; }
        .stat-trend { font-size: 0.75rem; margin-top: 8px; }
        .trend-up { color: var(--accent-green); }
        .trend-down { color: var(--danger); }
        
        /* Main Layout */
        .dashboard-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-bottom: 40px; }
        @media (max-width: 900px) { .dashboard-two-col { grid-template-columns: 1fr; } }
        
        /* Cards */
        .card { background: white; border-radius: 28px; padding: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 32px; }
        .card h3 { color: var(--dark-green); font-size: 1.3rem; margin-bottom: 20px; border-left: 4px solid var(--accent-green); padding-left: 16px; }
        
        /* Progress Bar */
        .progress-section { margin: 16px 0; }
        .progress-label { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem; color: #4A5A4E; }
        .progress-bar-bg { background: #E8EDE8; border-radius: 20px; height: 12px; overflow: hidden; }
        .progress-bar-fill { background: linear-gradient(90deg, var(--accent-green), #4A9E5E); height: 100%; border-radius: 20px; transition: width 0.5s ease; }
        
        /* Course List */
        .course-item { margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #E8EDE8; }
        .course-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; }
        .course-name { font-weight: 600; color: var(--dark-green); font-size: 1.05rem; }
        .course-status { font-size: 0.75rem; padding: 4px 12px; border-radius: 30px; }
        .status-in-progress { background: #E0F2E5; color: var(--accent-green); }
        .status-completed { background: #E0E8E0; color: var(--dark-green); }
        .course-stats { display: flex; gap: 20px; font-size: 0.8rem; color: #6B7C6F; margin-top: 12px; flex-wrap: wrap; }
        
        /* Chart Styles */
        .chart-container { margin-top: 20px; }
        .chart-header { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .week-selector { display: flex; gap: 8px; }
        .week-btn { background: #E8EDE8; border: none; padding: 6px 16px; border-radius: 30px; cursor: pointer; font-size: 0.8rem; transition: 0.2s; }
        .week-btn.active { background: var(--accent-green); color: white; }
        .chart-bars { display: flex; justify-content: space-around; align-items: flex-end; height: 220px; gap: 12px; }
        .chart-bar-wrapper { display: flex; flex-direction: column; align-items: center; flex: 1; }
        .chart-bar { background: linear-gradient(180deg, var(--accent-green), #4A9E5E); width: 100%; border-radius: 12px 12px 4px 4px; transition: height 0.3s ease; min-height: 4px; }
        .chart-label { margin-top: 12px; font-size: 0.8rem; color: #6B7C6F; }
        .chart-value { font-size: 0.75rem; font-weight: bold; color: var(--dark-green); margin-bottom: 6px; }
        
        /* Skill Mastery */
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 20px; }
        .skill-item { display: flex; flex-direction: column; gap: 8px; }
        .skill-header { display: flex; justify-content: space-between; align-items: center; }
        .skill-name { font-size: 0.9rem; font-weight: 600; color: var(--dark-green); }
        .skill-percent { font-size: 0.85rem; font-weight: bold; color: var(--accent-green); }
        .skill-bar { background: #E8EDE8; border-radius: 20px; height: 8px; overflow: hidden; }
        .skill-fill { background: linear-gradient(90deg, var(--accent-green), #6ABF7A); height: 100%; border-radius: 20px; transition: width 0.3s ease; }
        .skill-level { font-size: 0.7rem; color: #8A9A8E; }
        
        /* Milestones & Achievements */
        .milestone-item, .achievement-item { display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px solid #E8EDE8; }
        .milestone-info h4 { font-size: 1rem; color: var(--dark-green); }
        .milestone-info p { font-size: 0.8rem; color: #6B7C6F; }
        .milestone-reward { background: var(--light-mint); padding: 4px 12px; border-radius: 30px; font-size: 0.75rem; font-weight: 600; color: var(--accent-green); }
        .achievement-xp { color: var(--gold); font-weight: bold; font-size: 0.85rem; }
        .achievement-icon { font-size: 1.5rem; margin-right: 12px; }
        
        /* Insights Cards */
        .insights-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
        .insight-card { background: var(--light-mint); border-radius: 20px; padding: 16px; text-align: center; }
        .insight-value { font-size: 1.4rem; font-weight: bold; color: var(--dark-green); margin: 8px 0; }
        
        /* Recommendations */
        .recommendation-card { background: linear-gradient(135deg, var(--light-mint), white); border-radius: 20px; padding: 20px; margin-bottom: 16px; border-left: 4px solid var(--accent-green); }
        .recommendation-card h4 { color: var(--dark-green); margin-bottom: 8px; }
        .priority-high { border-left-color: var(--warning); }
        .btn-sm { background: var(--dark-green); color: white; border: none; padding: 8px 20px; border-radius: 40px; cursor: pointer; margin-top: 12px; font-size: 0.85rem; transition: 0.2s; }
        .btn-sm:hover { background: var(--accent-green); transform: translateY(-2px); }
        
        /* XP Level Card */
        .xp-card { background: linear-gradient(135deg, var(--dark-green), #1A4A2A); color: white; border-radius: 24px; padding: 24px; margin-bottom: 32px; }
        .xp-level { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
        .xp-number { font-size: 2.5rem; font-weight: bold; }
        .xp-label { font-size: 0.8rem; opacity: 0.8; }
        
        /* Footer */
        .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 40px 32px; margin-top: 60px; }
        .footer a { color: #CCDDCC; text-decoration: none; margin: 0 12px; }
        .footer a:hover { color: white; }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; }
            .nav-links a { margin: 0 12px; }
            .container { padding: 0 20px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        .text-center { text-align: center; }
        .text-green { color: var(--accent-green); }
        .mb-4 { margin-bottom: 16px; }
        .mt-4 { margin-top: 16px; }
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
            <a href="progress.php" class="active">Progress</a>
            <a href="profile.php">Profile</a>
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

    <div class="progress-hero">
        <div class="container">
            <h1>Your Learning Analytics Dashboard</h1>
            <p>Track your progress, celebrate achievements, and stay motivated on your learning journey</p>
        </div>
    </div>

    <div class="container">
        <!-- XP Level Card -->
        <div class="xp-card">
            <div class="xp-level">
                <div>
                    <div class="xp-number">Level 7</div>
                    <div class="xp-label">Learning Champion</div>
                </div>
                <div style="flex: 1; max-width: 400px;">
                    <div class="progress-label" style="color: white;"><span><?php echo number_format($current_xp); ?> XP</span><span><?php echo number_format($next_level_xp); ?> XP</span></div>
                    <div class="progress-bar-bg" style="background: rgba(255,255,255,0.3);"><div class="progress-bar-fill" style="width: <?php echo $xp_progress_percent; ?>%; background: white;"></div></div>
                    <div class="xp-label mt-4"><?php echo number_format($xp_needed); ?> XP needed for next level</div>
                </div>
                <div>
                    <div class="xp-number">#<?php echo $user_progress_data['rank']; ?></div>
                    <div class="xp-label">Global Rank (Top <?php echo $user_progress_data['rank_percentile']; ?>%)</div>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon">📊</div><div class="stat-value"><?php echo $user_progress_data['overall']; ?>%</div><div class="stat-label">Overall Progress</div><div class="stat-trend trend-up">↑ 12% this month</div></div>
            <div class="stat-card"><div class="stat-icon">⏱️</div><div class="stat-value"><?php echo $user_progress_data['total_hours_learned']; ?></div><div class="stat-label">Hours Learned</div><div class="stat-trend trend-up">↑ 8 hrs from last month</div></div>
            <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-value"><?php echo $user_progress_data['total_quizzes_taken']; ?></div><div class="stat-label">Quizzes Taken</div><div class="stat-trend trend-up">↑ 6 this month</div></div>
            <div class="stat-card"><div class="stat-icon">⭐</div><div class="stat-value"><?php echo $user_progress_data['average_quiz_score']; ?>%</div><div class="stat-label">Avg. Quiz Score</div><div class="stat-trend trend-up">↑ 5% improvement</div></div>
            <div class="stat-card"><div class="stat-icon">🔥</div><div class="stat-value"><?php echo $user_progress_data['current_streak']; ?></div><div class="stat-label">Day Streak</div><div class="stat-trend trend-up">Best: <?php echo $user_progress_data['longest_streak']; ?> days</div></div>
            <div class="stat-card"><div class="stat-icon">🏆</div><div class="stat-value"><?php echo number_format($user_progress_data['total_xp']); ?></div><div class="stat-label">Total XP</div><div class="stat-trend trend-up">+450 this week</div></div>
        </div>

        <!-- Two Column Layout -->
        <div class="dashboard-two-col">
            <!-- Left Column -->
            <div>
                <!-- Overall Progress Card -->
                <div class="card">
                    <h3>Overall Learning Progress</h3>
                    <div class="progress-section">
                        <div class="progress-label"><span>Overall Completion</span><span><?php echo $user_progress_data['overall']; ?>%</span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: <?php echo $user_progress_data['overall']; ?>%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Courses Completed</span><span><?php echo $user_progress_data['courses_completed']; ?>/<?php echo $user_progress_data['courses_enrolled']; ?></span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: <?php echo round(($user_progress_data['courses_completed'] / $user_progress_data['courses_enrolled']) * 100); ?>%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Weekly Goal (hours)</span><span><?php echo $user_progress_data['weekly_progress']; ?>/<?php echo $user_progress_data['weekly_goal']; ?></span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: <?php echo round(($user_progress_data['weekly_progress'] / $user_progress_data['weekly_goal']) * 100); ?>%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Monthly Goal (hours)</span><span><?php echo $user_progress_data['monthly_progress']; ?>/<?php echo $user_progress_data['monthly_goal']; ?></span></div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: <?php echo round(($user_progress_data['monthly_progress'] / $user_progress_data['monthly_goal']) * 100); ?>%;"></div></div>
                    </div>
                </div>

                <!-- Course Progress List -->
                <div class="card">
                    <h3>Course Progress Details</h3>
                    <?php foreach($courses_progress as $course): ?>
                    <div class="course-item">
                        <div class="course-header">
                            <span class="course-name"><?php echo htmlspecialchars($course['name']); ?></span>
                            <span class="course-status status-<?php echo $course['status']; ?>"><?php echo $course['status'] == 'completed' ? '✓ Completed' : 'In Progress'; ?></span>
                        </div>
                        <div class="progress-section">
                            <div class="progress-label"><span><?php echo $course['completed_lessons']; ?>/<?php echo $course['total_lessons']; ?> lessons</span><span><?php echo $course['progress']; ?>%</span></div>
                            <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: <?php echo $course['progress']; ?>%;"></div></div>
                        </div>
                        <div class="course-stats">
                            <span>⏱️ <?php echo $course['time_spent']; ?> hours spent</span>
                            <span>📅 Last active: <?php echo date('M d', strtotime($course['last_accessed'])); ?></span>
                            <span>📊 Avg Quiz: <?php echo $course['quiz_scores'] ? round(array_sum($course['quiz_scores']) / count($course['quiz_scores'])) : 0; ?>%</span>
                            <span>🎯 Est. completion: <?php echo isset($course['estimated_completion']) ? date('M d', strtotime($course['estimated_completion'])) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <!-- Weekly Activity Chart -->
                <div class="card">
                    <h3>Weekly Learning Activity</h3>
                    <div class="chart-header">
                        <span>Minutes spent learning</span>
                        <div class="week-selector">
                            <button class="week-btn active" data-week="current">This Week</button>
                            <button class="week-btn" data-week="week1">Last Week</button>
                            <button class="week-btn" data-week="week2">2 Weeks Ago</button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="chart-bars" id="activity-chart">
                            <?php 
                            $max_value = max($weekly_activity['current_week']);
                            foreach($weekly_activity['current_week'] as $day => $minutes): 
                                $height_percent = ($minutes / $max_value) * 100;
                            ?>
                            <div class="chart-bar-wrapper">
                                <div class="chart-value"><?php echo floor($minutes / 60); ?>h <?php echo $minutes % 60; ?>m</div>
                                <div class="chart-bar" style="height: <?php echo max(8, $height_percent); ?>%; min-height: 20px;"></div>
                                <div class="chart-label"><?php echo $day; ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mt-4 text-center" style="font-size: 0.85rem; color: #6B7C6F;">
                        Weekly total: <?php echo floor($current_week_total / 60); ?> hours <?php echo $current_week_total % 60; ?> minutes
                        <span class="trend-up" style="margin-left: 12px;">↑ <?php echo abs($weekly_trend); ?>% vs last week</span>
                    </div>
                </div>

                <!-- Skill Mastery -->
                <div class="card">
                    <h3>Skill Mastery Assessment</h3>
                    <div class="skills-grid">
                        <?php foreach(array_slice($skill_mastery, 0, 8) as $skill): ?>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name"><?php echo $skill['name']; ?></span>
                                <span class="skill-percent"><?php echo $skill['percent']; ?>%</span>
                            </div>
                            <div class="skill-bar"><div class="skill-fill" style="width: <?php echo $skill['percent']; ?>%;"></div></div>
                            <div class="skill-level">Level: <?php echo $skill['level']; ?> • <?php echo $skill['quizzes_passed']; ?> quizzes passed</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Upcoming Milestones -->
                <div class="card">
                    <h3>Upcoming Milestones</h3>
                    <?php foreach($upcoming_milestones as $milestone): ?>
                    <div class="milestone-item">
                        <div class="milestone-info">
                            <h4><?php echo htmlspecialchars($milestone['name']); ?></h4>
                            <p><?php echo $milestone['days_left']; ?> days remaining • Progress: <?php echo $milestone['progress']; ?>%</p>
                            <div class="progress-bar-bg" style="height: 4px;"><div class="progress-bar-fill" style="width: <?php echo $milestone['progress']; ?>%; height: 4px;"></div></div>
                        </div>
                        <div class="milestone-reward">+<?php echo $milestone['reward']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Learning Insights Row -->
        <div class="card">
            <h3>Learning Insights & Analytics</h3>
            <div class="insights-grid">
                <?php foreach($learning_insights as $insight): ?>
                <div class="insight-card">
                    <div style="font-size: 0.8rem; color: #6B7C6F;"><?php echo $insight['title']; ?></div>
                    <div class="insight-value"><?php echo $insight['value']; ?></div>
                    <div style="font-size: 0.75rem;"><?php echo $insight['description']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Recent Achievements -->
        <div class="card">
            <h3>Recent Achievements & Badges</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <?php foreach($recent_achievements as $achievement): ?>
                <div class="achievement-item" style="border: 1px solid #E8EDE8; border-radius: 20px; padding: 16px;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div class="achievement-icon"><?php echo $achievement['icon']; ?></div>
                        <div style="flex: 1;">
                            <strong><?php echo htmlspecialchars($achievement['name']); ?></strong>
                            <p style="font-size: 0.75rem; color: #6B7C6F;"><?php echo htmlspecialchars($achievement['description']); ?></p>
                            <p style="font-size: 0.7rem; color: #8A9A8E;"><?php echo date('M d, Y', strtotime($achievement['date'])); ?></p>
                        </div>
                        <div class="achievement-xp">+<?php echo $achievement['xp']; ?> XP</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Personalized Recommendations -->
        <div class="card">
            <h3>Personalized Recommendations</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <?php foreach($recommendations as $rec): ?>
                <div class="recommendation-card <?php echo $rec['priority'] == 'high' ? 'priority-high' : ''; ?>">
                    <h4>
                        <?php if($rec['type'] == 'course'): ?>📚 <?php elseif($rec['type'] == 'quiz'): ?>📝 <?php elseif($rec['type'] == 'project'): ?>💻 <?php else: ?>👥 <?php endif; ?>
                        <?php echo htmlspecialchars($rec['name']); ?>
                    </h4>
                    <p style="font-size: 0.85rem; color: #5A6B5E;"><?php echo htmlspecialchars($rec['reason']); ?></p>
                    <button class="btn-sm">Start Now</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Monthly Progress Trend -->
        <div class="card">
            <h3>Monthly Progress Trend</h3>
            <div class="chart-bars" style="height: 150px;">
                <?php 
                $max_monthly = max($monthly_progress);
                foreach($monthly_progress as $month => $percent): 
                    if($percent > 0 || $month == 'Jan' || $month == 'Feb' || $month == 'Mar' || $month == 'Apr'):
                        $height_percent = $max_monthly > 0 ? ($percent / $max_monthly) * 100 : 0;
                ?>
                <div class="chart-bar-wrapper">
                    <div class="chart-value"><?php echo $percent; ?>%</div>
                    <div class="chart-bar" style="height: <?php echo max(8, $height_percent); ?>%; background: linear-gradient(180deg, var(--gold), #E8B84D);"></div>
                    <div class="chart-label"><?php echo $month; ?></div>
                </div>
                <?php endif; endforeach; ?>
            </div>
            <p class="text-center mt-4" style="font-size: 0.8rem; color: #6B7C6F;">Your learning progress over time - keep building momentum</p>
        </div>
    </div>

    <div class="footer">
        <p>© 2026 LearnSmart — Professional Learning Analytics Platform</p>
        <p style="margin-top: 12px;">
            <a href="about.php">About Us</a> | 
            <a href="courses.php">All Courses</a> | 
            <a href="progress.php">Progress Tracker</a> | 
            <a href="profile.php">Profile</a> | 
            <a href="contact.php">Contact</a>
        </p>
    </div>

    <script>
        // Week selector functionality
        document.querySelectorAll('.week-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.week-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                // In production, this would update the chart with AJAX
                // For demo purposes, we'll just show a console message
                console.log('Week selected: ' + this.textContent);
            });
        });
    </script>
</body>
</html>