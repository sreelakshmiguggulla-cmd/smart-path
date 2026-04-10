<?php
// ===============================================
// FILE: courses.php (Professional Course Catalog)
// Description: Complete course listing with categories, search, filters, and enrollment
// ===============================================
require_once 'config/database.php';

// Sample course data (in production, this would come from a database table)
$courses = [
    1 => [
        'id' => 1,
        'title' => 'Complete Python Programming Bootcamp',
        'category' => 'programming',
        'level' => 'beginner',
        'duration' => '40 hours',
        'students' => 12450,
        'rating' => 4.8,
        'price' => 49.99,
        'image' => 'https://placehold.co/400x250/1A3A24/FFFFFF?text=Python',
        'description' => 'Master Python from scratch with hands-on projects, including web scraping, data analysis, and automation.',
        'instructor' => 'Dr. Sarah Johnson',
        'lessons' => 156,
        'certificate' => true
    ],
    2 => [
        'id' => 2,
        'title' => 'Full Stack Web Development',
        'category' => 'web',
        'level' => 'intermediate',
        'duration' => '120 hours',
        'students' => 8750,
        'rating' => 4.9,
        'price' => 79.99,
        'image' => 'https://placehold.co/400x250/0F2B14/FFFFFF?text=Web+Dev',
        'description' => 'Become a full stack developer with HTML, CSS, JavaScript, React, Node.js, and MongoDB.',
        'instructor' => 'Michael Chen',
        'lessons' => 320,
        'certificate' => true
    ],
    3 => [
        'id' => 3,
        'title' => 'Data Science & Machine Learning',
        'category' => 'data-science',
        'level' => 'advanced',
        'duration' => '85 hours',
        'students' => 5320,
        'rating' => 4.7,
        'price' => 89.99,
        'image' => 'https://placehold.co/400x250/2A6E3A/FFFFFF?text=Data+Science',
        'description' => 'Learn data analysis, visualization, statistical modeling, and machine learning algorithms with real-world datasets.',
        'instructor' => 'Prof. Emily Rodriguez',
        'lessons' => 210,
        'certificate' => true
    ],
    4 => [
        'id' => 4,
        'title' => 'Advanced Mathematics for AI',
        'category' => 'mathematics',
        'level' => 'advanced',
        'duration' => '60 hours',
        'students' => 3420,
        'rating' => 4.6,
        'price' => 59.99,
        'image' => 'https://placehold.co/400x250/1A3A24/FFFFFF?text=Mathematics',
        'description' => 'Master linear algebra, calculus, probability, and statistics essential for artificial intelligence.',
        'instructor' => 'Dr. James Wilson',
        'lessons' => 145,
        'certificate' => true
    ],
    5 => [
        'id' => 5,
        'title' => 'JavaScript: The Complete Guide',
        'category' => 'programming',
        'level' => 'beginner',
        'duration' => '45 hours',
        'students' => 9870,
        'rating' => 4.8,
        'price' => 44.99,
        'image' => 'https://placehold.co/400x250/0F2B14/FFFFFF?text=JavaScript',
        'description' => 'From fundamentals to advanced concepts like closures, promises, async/await, and ES6+ features.',
        'instructor' => 'David Kim',
        'lessons' => 180,
        'certificate' => true
    ],
    6 => [
        'id' => 6,
        'title' => 'Database Design & SQL Mastery',
        'category' => 'data-science',
        'level' => 'intermediate',
        'duration' => '35 hours',
        'students' => 6210,
        'rating' => 4.7,
        'price' => 39.99,
        'image' => 'https://placehold.co/400x250/2A6E3A/FFFFFF?text=SQL',
        'description' => 'Learn MySQL, PostgreSQL, database normalization, complex queries, and performance optimization.',
        'instructor' => 'Lisa Wang',
        'lessons' => 98,
        'certificate' => true
    ],
    7 => [
        'id' => 7,
        'title' => 'React & Next.js Masterclass',
        'category' => 'web',
        'level' => 'intermediate',
        'duration' => '55 hours',
        'students' => 7430,
        'rating' => 4.9,
        'price' => 69.99,
        'image' => 'https://placehold.co/400x250/1A3A24/FFFFFF?text=React',
        'description' => 'Build modern web applications with React hooks, context API, Next.js SSR, and Tailwind CSS.',
        'instructor' => 'Alex Morgan',
        'lessons' => 165,
        'certificate' => true
    ],
    8 => [
        'id' => 8,
        'title' => 'Cybersecurity Fundamentals',
        'category' => 'security',
        'level' => 'beginner',
        'duration' => '40 hours',
        'students' => 4890,
        'rating' => 4.7,
        'price' => 54.99,
        'image' => 'https://placehold.co/400x250/0F2B14/FFFFFF?text=Security',
        'description' => 'Understand network security, cryptography, ethical hacking, and security best practices.',
        'instructor' => 'Robert Taylor',
        'lessons' => 112,
        'certificate' => true
    ],
    9 => [
        'id' => 9,
        'title' => 'Cloud Computing with AWS',
        'category' => 'cloud',
        'level' => 'intermediate',
        'duration' => '50 hours',
        'students' => 5670,
        'rating' => 4.8,
        'price' => 74.99,
        'image' => 'https://placehold.co/400x250/2A6E3A/FFFFFF?text=AWS',
        'description' => 'Master AWS services: EC2, S3, Lambda, RDS, and prepare for AWS certification exams.',
        'instructor' => 'Maria Garcia',
        'lessons' => 142,
        'certificate' => true
    ],
    10 => [
        'id' => 10,
        'title' => 'Mobile App Development with Flutter',
        'category' => 'mobile',
        'level' => 'intermediate',
        'duration' => '60 hours',
        'students' => 3980,
        'rating' => 4.6,
        'price' => 64.99,
        'image' => 'https://placehold.co/400x250/1A3A24/FFFFFF?text=Flutter',
        'description' => 'Build cross-platform iOS and Android apps using Flutter and Dart with real-world projects.',
        'instructor' => 'Chris Evans',
        'lessons' => 178,
        'certificate' => true
    ],
    11 => [
        'id' => 11,
        'title' => 'Artificial Intelligence & Deep Learning',
        'category' => 'ai',
        'level' => 'advanced',
        'duration' => '90 hours',
        'students' => 4210,
        'rating' => 4.9,
        'price' => 99.99,
        'image' => 'https://placehold.co/400x250/0F2B14/FFFFFF?text=AI',
        'description' => 'Neural networks, TensorFlow, PyTorch, computer vision, NLP, and generative AI models.',
        'instructor' => 'Dr. Andrew Ng',
        'lessons' => 245,
        'certificate' => true
    ],
    12 => [
        'id' => 12,
        'title' => 'Digital Marketing Mastery',
        'category' => 'marketing',
        'level' => 'beginner',
        'duration' => '38 hours',
        'students' => 8230,
        'rating' => 4.7,
        'price' => 44.99,
        'image' => 'https://placehold.co/400x250/2A6E3A/FFFFFF?text=Marketing',
        'description' => 'SEO, social media marketing, content strategy, Google Analytics, and email marketing campaigns.',
        'instructor' => 'Sophia Lee',
        'lessons' => 95,
        'certificate' => true
    ]
];

// Get filter parameters
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$level = isset($_GET['level']) ? $_GET['level'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filter courses
$filtered_courses = array_filter($courses, function($course) use ($category, $level, $search) {
    if ($category !== 'all' && $course['category'] !== $category) return false;
    if ($level !== 'all' && $course['level'] !== $level) return false;
    if ($search !== '' && stripos($course['title'], $search) === false && stripos($course['description'], $search) === false) return false;
    return true;
});

// Category counts
$category_counts = [];
foreach ($courses as $course) {
    $cat = $course['category'];
    $category_counts[$cat] = ($category_counts[$cat] ?? 0) + 1;
}

// Get featured courses (top 4 by rating)
usort($courses, function($a, $b) { return $b['rating'] <=> $a['rating']; });
$featured_courses = array_slice($courses, 0, 4);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses | LearnSmart - Professional Learning Platform</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', 'Inter', system-ui; background: #F9FBF9; color: #0A0F0C; line-height: 1.5; }
        :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; --gold: #C9A03D; }
        
        /* Navigation */
        .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; position: sticky; top: 0; z-index: 100; }
        .navbar h2 { color: white; font-size: 1.5rem; }
        .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; transition: 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: white; text-decoration: underline; }
        
        /* Container */
        .container { max-width: 1400px; margin: 0 auto; padding: 0 32px; }
        
        /* Hero Section */
        .hero-courses { background: linear-gradient(135deg, var(--dark-green) 0%, #1A4A2A 100%); color: white; padding: 60px 0; margin-bottom: 40px; }
        .hero-courses h1 { font-size: 3rem; margin-bottom: 16px; }
        .hero-courses p { font-size: 1.2rem; opacity: 0.9; max-width: 600px; }
        
        /* Search Bar */
        .search-section { background: white; border-radius: 60px; padding: 8px; display: flex; gap: 12px; max-width: 500px; margin-top: 24px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
        .search-section input { flex: 1; padding: 14px 24px; border: none; border-radius: 40px; font-size: 1rem; outline: none; }
        .search-section button { background: var(--accent-green); color: white; border: none; padding: 14px 32px; border-radius: 40px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .search-section button:hover { background: #1E5A2E; }
        
        /* Filters */
        .filters { background: white; border-radius: 24px; padding: 24px; margin-bottom: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .filter-group { display: flex; flex-wrap: wrap; gap: 20px; align-items: center; justify-content: space-between; }
        .filter-buttons { display: flex; flex-wrap: wrap; gap: 12px; }
        .filter-btn { background: #F0F4F0; border: none; padding: 10px 24px; border-radius: 40px; cursor: pointer; font-weight: 500; transition: 0.2s; }
        .filter-btn:hover, .filter-btn.active { background: var(--dark-green); color: white; }
        .results-count { color: #4A5A4E; font-weight: 500; }
        
        /* Course Grid */
        .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 32px; margin: 40px 0; }
        .course-card { background: white; border-radius: 28px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; }
        .course-card:hover { transform: translateY(-6px); box-shadow: 0 20px 35px rgba(0,0,0,0.1); }
        .course-image { height: 200px; background-size: cover; background-position: center; position: relative; }
        .course-badge { position: absolute; top: 16px; right: 16px; background: var(--accent-green); color: white; padding: 6px 14px; border-radius: 30px; font-size: 0.75rem; font-weight: 600; }
        .course-content { padding: 24px; }
        .course-title { font-size: 1.35rem; color: var(--dark-green); margin-bottom: 12px; }
        .course-description { color: #5A6B5E; font-size: 0.9rem; margin-bottom: 16px; line-height: 1.5; }
        .course-meta { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; font-size: 0.85rem; color: #6B7C6F; }
        .course-meta span { display: flex; align-items: center; gap: 6px; }
        .rating { color: var(--gold); font-weight: bold; }
        .price { font-size: 1.5rem; font-weight: bold; color: var(--accent-green); margin: 16px 0; }
        .enroll-btn { background: var(--dark-green); color: white; border: none; padding: 12px 24px; border-radius: 40px; font-weight: 600; cursor: pointer; width: 100%; transition: 0.2s; }
        .enroll-btn:hover { background: var(--accent-green); }
        
        /* Featured Section */
        .featured-section { background: var(--light-mint); border-radius: 48px; padding: 48px; margin: 60px 0; }
        .featured-section h2 { color: var(--dark-green); font-size: 2rem; margin-bottom: 32px; text-align: center; }
        .featured-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
        .featured-card { background: white; border-radius: 24px; padding: 24px; text-align: center; transition: 0.2s; }
        .featured-card:hover { transform: scale(1.02); }
        .featured-card h3 { color: var(--dark-green); margin-bottom: 12px; }
        .featured-rating { color: var(--gold); margin-bottom: 8px; }
        
        /* Footer */
        .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 40px 32px; margin-top: 60px; }
        .footer a { color: #CCDDCC; text-decoration: none; margin: 0 12px; }
        .footer a:hover { color: white; }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; }
            .nav-links a { margin: 0 12px; }
            .container { padding: 0 20px; }
            .hero-courses h1 { font-size: 2rem; }
            .course-grid { grid-template-columns: 1fr; }
            .filter-group { flex-direction: column; align-items: flex-start; }
        }
        
        .no-results { text-align: center; padding: 60px; background: white; border-radius: 28px; }
        .no-results h3 { color: var(--dark-green); margin-bottom: 16px; }
        
        .pagination { display: flex; justify-content: center; gap: 12px; margin: 40px 0; }
        .page-btn { background: white; border: 1px solid #E2E8E2; padding: 10px 16px; border-radius: 8px; cursor: pointer; transition: 0.2s; }
        .page-btn:hover, .page-btn.active { background: var(--dark-green); color: white; border-color: var(--dark-green); }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>LearnSmart</h2>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="courses.php" class="active">Courses</a>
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

    <div class="hero-courses">
        <div class="container">
            <h1>Explore Our Courses</h1>
            <p>Master new skills with industry-leading content from expert instructors. Choose from 50+ professional courses.</p>
            <form method="GET" class="search-section">
                <input type="text" name="search" placeholder="Search for courses..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="filters">
            <div class="filter-group">
                <div class="filter-buttons">
                    <a href="?category=all&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'all' ? 'active' : ''; ?>">All Categories</a>
                    <a href="?category=programming&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'programming' ? 'active' : ''; ?>">Programming</a>
                    <a href="?category=web&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'web' ? 'active' : ''; ?>">Web Development</a>
                    <a href="?category=data-science&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'data-science' ? 'active' : ''; ?>">Data Science</a>
                    <a href="?category=ai&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'ai' ? 'active' : ''; ?>">Artificial Intelligence</a>
                    <a href="?category=mathematics&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'mathematics' ? 'active' : ''; ?>">Mathematics</a>
                    <a href="?category=security&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'security' ? 'active' : ''; ?>">Cybersecurity</a>
                    <a href="?category=cloud&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'cloud' ? 'active' : ''; ?>">Cloud Computing</a>
                    <a href="?category=mobile&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'mobile' ? 'active' : ''; ?>">Mobile Development</a>
                    <a href="?category=marketing&level=<?php echo $level; ?>&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $category === 'marketing' ? 'active' : ''; ?>">Marketing</a>
                </div>
                <div class="filter-buttons">
                    <a href="?category=<?php echo $category; ?>&level=all&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $level === 'all' ? 'active' : ''; ?>">All Levels</a>
                    <a href="?category=<?php echo $category; ?>&level=beginner&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $level === 'beginner' ? 'active' : ''; ?>">Beginner</a>
                    <a href="?category=<?php echo $category; ?>&level=intermediate&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $level === 'intermediate' ? 'active' : ''; ?>">Intermediate</a>
                    <a href="?category=<?php echo $category; ?>&level=advanced&search=<?php echo urlencode($search); ?>" class="filter-btn <?php echo $level === 'advanced' ? 'active' : ''; ?>">Advanced</a>
                </div>
                <div class="results-count"><?php echo count($filtered_courses); ?> courses found</div>
            </div>
        </div>

        <?php if(empty($filtered_courses)): ?>
            <div class="no-results">
                <h3>No courses found matching your criteria</h3>
                <p>Try adjusting your filters or search term.</p>
                <a href="courses.php" class="filter-btn" style="display: inline-block; margin-top: 20px;">Clear all filters</a>
            </div>
        <?php else: ?>
            <div class="course-grid">
                <?php foreach($filtered_courses as $course): ?>
                <div class="course-card">
                    <div class="course-image" style="background-image: url('<?php echo $course['image']; ?>'); background-size: cover;">
                        <span class="course-badge"><?php echo ucfirst($course['level']); ?></span>
                    </div>
                    <div class="course-content">
                        <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p class="course-description"><?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?></p>
                        <div class="course-meta">
                            <span>📚 <?php echo $course['lessons']; ?> lessons</span>
                            <span>⏱️ <?php echo $course['duration']; ?></span>
                            <span>👥 <?php echo number_format($course['students']); ?> students</span>
                        </div>
                        <div class="course-meta">
                            <span class="rating">⭐ <?php echo $course['rating']; ?> / 5</span>
                            <span>👨‍🏫 <?php echo htmlspecialchars($course['instructor']); ?></span>
                            <?php if($course['certificate']): ?>
                            <span>📜 Certificate</span>
                            <?php endif; ?>
                        </div>
                        <div class="price">$<?php echo $course['price']; ?></div>
                        <button class="enroll-btn" onclick="enrollCourse(<?php echo $course['id']; ?>, '<?php echo htmlspecialchars($course['title']); ?>')">Enroll Now</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Featured Courses Section -->
        <div class="featured-section">
            <h2>Top Rated Courses</h2>
            <div class="featured-grid">
                <?php foreach($featured_courses as $course): ?>
                <div class="featured-card">
                    <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                    <div class="featured-rating">⭐ <?php echo $course['rating']; ?> (<?php echo number_format($course['students']); ?>+ students)</div>
                    <p style="margin: 12px 0; color: #5A6B5E;"><?php echo htmlspecialchars(substr($course['description'], 0, 80)); ?>...</p>
                    <div style="font-weight: bold; color: var(--accent-green); margin: 12px 0;">$<?php echo $course['price']; ?></div>
                    <button class="enroll-btn" onclick="enrollCourse(<?php echo $course['id']; ?>, '<?php echo htmlspecialchars($course['title']); ?>')" style="width: auto; padding: 8px 24px;">Enroll Now</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© 2026 LearnSmart — Professional Learning Platform</p>
        <p style="margin-top: 12px;">
            <a href="about.php">About Us</a> | 
            <a href="courses.php">All Courses</a> | 
            <a href="contact.php">Contact</a> | 
            <a href="privacy.php">Privacy Policy</a> | 
            <a href="terms.php">Terms of Service</a>
        </p>
    </div>

    <script>
        function enrollCourse(courseId, courseTitle) {
            <?php if(isset($_SESSION['user_id'])): ?>
                if(confirm(`Enroll in "${courseTitle}"? You will get immediate access to all course materials.`)) {
                    alert(`Successfully enrolled in ${courseTitle}! Check your dashboard to start learning.`);
                    // In production, this would send an AJAX request to add to user's enrolled courses
                    window.location.href = `dashboard.php?enrolled=${courseId}`;
                }
            <?php else: ?>
                if(confirm(`Please login to enroll in "${courseTitle}". Would you like to login now?`)) {
                    window.location.href = `login.php?redirect=courses.php`;
                }
            <?php endif; ?>
        }
    </script>
</body>
</html>