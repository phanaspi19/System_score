<?php
/**
 * Dashboard - Admin/Teacher View
 */

require_once 'config/database.php';

if (!isLoggedIn() || isStudent() || isParent()) {
    redirect('index.php');
}

$userRole = getUserRole();
$userName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? '';

// Get dashboard statistics
try {
    $totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
    $totalClasses = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
    $totalSubjects = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    $totalMarks = $pdo->query("SELECT COUNT(*) FROM marks")->fetchColumn();
    $avgScore = $pdo->query("SELECT AVG(mark) FROM marks")->fetchColumn();
    
    // Recent marks
    $recentMarks = $pdo->query("
        SELECT m.*, sub.subject_name, s.first_name, s.last_name, c.class_name, e.exam_type
        FROM marks m
        JOIN subjects sub ON m.subject_id = sub.id
        JOIN students s ON m.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        JOIN exams e ON m.exam_id = e.id
        ORDER BY m.id DESC LIMIT 5
    ")->fetchAll();
    
    // Class list
    $classes = $pdo->query("SELECT c.*, mp.program_name, sp.sub_program_name, ct.type_name 
                           FROM classes c 
                           JOIN sub_programs sp ON c.sub_program_id = sp.id
                           JOIN class_types ct ON c.class_type_id = ct.id")->fetchAll();
    
    // Students per class
    $studentsPerClass = $pdo->query("
        SELECT c.class_name, COUNT(s.id) as student_count
        FROM classes c
        LEFT JOIN students s ON c.id = s.class_id
        GROUP BY c.id
    ")->fetchAll();
} catch (PDOException $e) {
    $totalStudents = $totalTeachers = $totalClasses = $totalSubjects = $totalMarks = 0;
    $avgScore = 0;
    $recentMarks = [];
    $classes = [];
    $studentsPerClass = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Score Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">🎓</div>
            <div class="sidebar-title">
                <h2>Score System</h2>
                <small>Management</small>
            </div>
            <button class="sidebar-close" onclick="toggleSidebar()">✕</button>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="pages/students.php">
                <span class="nav-icon">👨‍🎓</span>
                <span>Students</span>
            </a>
            <a href="pages/teachers.php">
                <span class="nav-icon">👨‍🏫</span>
                <span>Teachers</span>
            </a>
            <a href="pages/classes.php">
                <span class="nav-icon">🏫</span>
                <span>Classes</span>
            </a>
            <a href="pages/subjects.php">
                <span class="nav-icon">📚</span>
                <span>Subjects</span>
            </a>
            <a href="pages/marks.php">
                <span class="nav-icon">📝</span>
                <span>Marks</span>
            </a>
            <a href="pages/exams.php">
                <span class="nav-icon">📅</span>
                <span>Exams</span>
            </a>
            <a href="pages/attendance.php">
                <span class="nav-icon">✅</span>
                <span>Attendance</span>
            </a>
            <a href="pages/schedule.php">
                <span class="nav-icon">🕐</span>
                <span>Schedule</span>
            </a>
            <a href="pages/reports.php">
                <span class="nav-icon">📈</span>
                <span>Reports</span>
            </a>
            <a href="pages/settings.php">
                <span class="nav-icon">⚙️</span>
                <span>Settings</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn">
                <span>🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <div class="main-content">
        <header class="header">
            <div class="header-content">
                <div class="header-info">
                    <h1>Dashboard</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($userName); ?>!</p>
                </div>
                <div class="header-actions">
                    <div class="user-profile">
                        <div class="user-avatar"><?php echo strtoupper(substr($userName, 0, 1)); ?></div>
                        <div class="user-details">
                            <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                            <span class="user-role"><?php echo htmlspecialchars($userRole); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <main class="content">
            <!-- Stats Cards -->
            <section class="stats-section">
                <h2 class="section-title">Statistics Overview</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon students">👨‍🎓</div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo number_format($totalStudents); ?></span>
                            <span class="stat-label">Total Students</span>
                        </div>
                        <div class="stat-trend up">+12%</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon teachers">👨‍🏫</div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo number_format($totalTeachers); ?></span>
                            <span class="stat-label">Total Teachers</span>
                        </div>
                        <div class="stat-trend up">+5%</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon classes">🏫</div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo number_format($totalClasses); ?></span>
                            <span class="stat-label">Total Classes</span>
                        </div>
                        <div class="stat-trend neutral">0%</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon subjects">📚</div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo number_format($totalSubjects); ?></span>
                            <span class="stat-label">Total Subjects</span>
                        </div>
                        <div class="stat-trend up">+8%</div>
                    </div>
                </div>
            </section>
            
            <!-- Performance Section -->
            <section class="performance-section">
                <h2 class="section-title">Performance Overview</h2>
                <div class="charts-row">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>📊 Average Score</h3>
                            <span class="chart-badge">Overall</span>
                        </div>
                        <div class="score-display">
                            <div class="score-circle">
                                <svg viewBox="0 0 100 100">
                                    <circle class="score-bg" cx="50" cy="50" r="45"/>
                                    <circle class="score-fill" cx="50" cy="50" r="45"
                                        style="stroke-dasharray: <?php echo $avgScore * 2.83; ?> 283"/>
                                </svg>
                                <span class="score-value"><?php echo number_format($avgScore, 1); ?>%</span>
                            </div>
                            <div class="score-legend">
                                <div class="legend-item">
                                    <span class="legend-color excellent"></span>
                                    <span>Excellent (90-100)</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color good"></span>
                                    <span>Good (80-89)</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color average"></span>
                                    <span>Average (70-79)</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color needs-improvement"></span>
                                    <span>Needs Improvement (<70)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>📝 Marks Summary</h3>
                            <span class="chart-badge">Total: <?php echo number_format($totalMarks); ?></span>
                        </div>
                        <div class="marks-summary">
                            <div class="summary-item">
                                <div class="summary-icon pass">✓</div>
                                <div class="summary-info">
                                    <span class="summary-value"><?php echo round($avgScore); ?>%</span>
                                    <span class="summary-label">Pass Rate</span>
                                </div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-icon above-avg">↑</div>
                                <div class="summary-info">
                                    <span class="summary-value"><?php echo number_format($totalMarks); ?></span>
                                    <span class="summary-label">Total Entries</span>
                                </div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-icon top">★</div>
                                <div class="summary-info">
                                    <span class="summary-value"><?php echo number_format($avgScore); ?>%</span>
                                    <span class="summary-label">Average Score</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Tables Section -->
            <section class="tables-section">
                <h2 class="section-title">Recent Activity</h2>
                <div class="tables-row">
                    <div class="table-card">
                        <div class="table-header">
                            <h3>📝 Recent Marks</h3>
                            <a href="pages/marks.php" class="view-all-btn">View All →</a>
                        </div>
                        <?php if (!empty($recentMarks)): ?>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Class</th>
                                            <th>Subject</th>
                                            <th>Mark</th>
                                            <th>Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentMarks as $mark): ?>
                                            <tr>
                                                <td>
                                                    <div class="student-info">
                                                        <span class="student-avatar">
                                                            <?php echo strtoupper(substr($mark['first_name'], 0, 1)); ?>
                                                        </span>
                                                        <span><?php echo htmlspecialchars($mark['first_name'] . ' ' . $mark['last_name']); ?></span>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($mark['class_name']); ?></td>
                                                <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                                <td>
                                                    <span class="mark-value"><?php echo $mark['mark']; ?></span>
                                                </td>
                                                <td>
                                                    <span class="status-badge <?php echo getGradeClass($mark['mark']); ?>">
                                                        <?php echo getGrade($mark['mark']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <span class="empty-icon">📭</span>
                                <p>No marks recorded yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="table-card">
                        <div class="table-header">
                            <h3>🏫 Class Overview</h3>
                            <a href="pages/classes.php" class="view-all-btn">View All →</a>
                        </div>
                        <?php if (!empty($classes)): ?>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Class</th>
                                            <th>Program</th>
                                            <th>Students</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($classes as $index => $class): ?>
                                            <?php 
                                            $studentCount = 0;
                                            foreach ($studentsPerClass as $spc) {
                                                if ($spc['class_name'] === $class['class_name']) {
                                                    $studentCount = $spc['student_count'];
                                                    break;
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td>
                                                    <span class="class-name"><?php echo htmlspecialchars($class['class_name']); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($class['sub_program_name']); ?></td>
                                                <td>
                                                    <span class="student-count">
                                                        <span class="count-icon">👥</span>
                                                        <?php echo $studentCount; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <span class="empty-icon">📭</span>
                                <p>No classes yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
        
        <footer class="footer">
            <p>© 2024 Score Management System. All rights reserved.</p>
        </footer>
    </div>
    
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggle.contains(e.target) && 
                sidebar.classList.contains('active')) {
                toggleSidebar();
            }
        });
    </script>
</body>
</html>
