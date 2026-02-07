<?php
require_once '../config/database.php';

if (!isAdmin() && !isTeacher()) {
    redirect('../index.php');
}

try {
    $totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
    $totalClasses = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
    $avgScore = floatval($pdo->query("SELECT AVG(mark) FROM marks")->fetchColumn() ?? 0);
    
    // Grade distribution
    $gradeA = $pdo->query("SELECT COUNT(*) FROM marks WHERE mark >= 90")->fetchColumn();
    $gradeB = $pdo->query("SELECT COUNT(*) FROM marks WHERE mark >= 80 AND mark < 90")->fetchColumn();
    $gradeC = $pdo->query("SELECT COUNT(*) FROM marks WHERE mark >= 70 AND mark < 80")->fetchColumn();
    $gradeD = $pdo->query("SELECT COUNT(*) FROM marks WHERE mark >= 60 AND mark < 70")->fetchColumn();
    $gradeF = $pdo->query("SELECT COUNT(*) FROM marks WHERE mark < 60")->fetchColumn();
    
    // Students per class
    $studentsPerClass = $pdo->query("
        SELECT c.class_name, COUNT(s.id) as count
        FROM classes c
        LEFT JOIN students s ON c.id = s.class_id
        GROUP BY c.id
    ")->fetchAll();
} catch (PDOException $e) {
    $totalStudents = $totalTeachers = $totalClasses = 0;
    $avgScore = 0;
    $gradeA = $gradeB = $gradeC = $gradeD = $gradeF = 0;
    $studentsPerClass = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Score System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="icon">🎓</div>
                <h2>Score System</h2>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="../dashboard.php"><span class="icon">📊</span> ទំព័រដើម</a></li>
                <li><a href="reports.php" class="active"><span class="icon">📈</span> រ�ាយការណ៍</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>📈 រ�ាយការណ៍</h1>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">👨‍🎓</div>
                    <h3><?php echo intval($totalStudents); ?></h3>
                    <p>Total Students</p>
                </div>
                <div class="stat-card">
                    <div class="icon">👨‍🏫</div>
                    <h3><?php echo intval($totalTeachers); ?></h3>
                    <p>Total Teachers</p>
                </div>
                <div class="stat-card">
                    <div class="icon">🏫</div>
                    <h3><?php echo intval($totalClasses); ?></h3>
                    <p>Total Classes</p>
                </div>
                <div class="stat-card">
                    <div class="icon">⭐</div>
                    <h3><?php echo number_format($avgScore, 1); ?>%</h3>
                    <p>Average Score</p>
                </div>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>📊 Grade Distribution</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 15px; padding: 20px;">
                    <div style="background: #e8f5e9; padding: 20px; border-radius: 15px; text-align: center;">
                        <div style="font-size: 28px; font-weight: bold; color: #4caf50;">A</div>
                        <h3 style="color: var(--primary-color); margin: 10px 0;"><?php echo intval($gradeA); ?></h3>
                    </div>
                    <div style="background: #e3f2fd; padding: 20px; border-radius: 15px; text-align: center;">
                        <div style="font-size: 28px; font-weight: bold; color: #2196f3;">B</div>
                        <h3 style="color: var(--primary-color); margin: 10px 0;"><?php echo intval($gradeB); ?></h3>
                    </div>
                    <div style="background: #fff3e0; padding: 20px; border-radius: 15px; text-align: center;">
                        <div style="font-size: 28px; font-weight: bold; color: #ff9800;">C</div>
                        <h3 style="color: var(--primary-color); margin: 10px 0;"><?php echo intval($gradeC); ?></h3>
                    </div>
                    <div style="background: #fce4ec; padding: 20px; border-radius: 15px; text-align: center;">
                        <div style="font-size: 28px; font-weight: bold; color: #e91e63;">D</div>
                        <h3 style="color: var(--primary-color); margin: 10px 0;"><?php echo intval($gradeD); ?></h3>
                    </div>
                    <div style="background: #ffebee; padding: 20px; border-radius: 15px; text-align: center;">
                        <div style="font-size: 28px; font-weight: bold; color: #f44336;">F</div>
                        <h3 style="color: var(--primary-color); margin: 10px 0;"><?php echo intval($gradeF); ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>🏫 Students per Class</h2>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Students</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($studentsPerClass as $class): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                <td><?php echo intval($class['count']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
