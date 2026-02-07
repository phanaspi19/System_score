<?php
require_once '../config/database.php';

if (!isStudent()) {
    redirect('../index.php');
}

$studentId = $_SESSION['user_id'];
$studentName = $_SESSION['full_name'] ?? '';
$className = $_SESSION['class_name'] ?? '';

// Get student details
try {
    $stmt = $pdo->prepare("
        SELECT s.*, c.class_name, c.grade_level, c.manage_section
        FROM students s
        JOIN classes c ON s.class_id = c.id
        WHERE s.id = ?
    ");
    $stmt->execute([$studentId]);
    $student = $stmt->fetch() ?? [];
    
    // Get marks
    $marks = $pdo->prepare("
        SELECT m.*, sub.subject_name, e.exam_name, e.exam_type, e.exam_date
        FROM marks m
        JOIN subjects sub ON m.subject_id = sub.id
        JOIN exams e ON m.exam_id = e.id
        WHERE m.student_id = ?
        ORDER BY e.exam_date DESC
    ");
    $marks->execute([$studentId]);
    $allMarks = $marks->fetchAll();
    
    // Calculate average
    $avgStmt = $pdo->prepare("SELECT AVG(mark) FROM marks WHERE student_id = ?");
    $avgStmt->execute([$studentId]);
    $average = floatval($avgStmt->fetchColumn() ?? 0);
    
    // Get schedule
    $schedule = $pdo->prepare("
        SELECT ss.*, sub.subject_name
        FROM student_schedule ss
        JOIN subjects sub ON ss.subject_id = sub.id
        WHERE ss.student_id = ?
        ORDER BY FIELD(ss.day_of_week, 'Mon','Tue','Wed','Thu','Fri','Sat'), ss.schedule_time
    ");
    $schedule->execute([$studentId]);
    $studentSchedule = $schedule->fetchAll();
    
    // Get attendance
    $att = $pdo->prepare("SELECT * FROM student_attendance WHERE student_id = ? ORDER BY date DESC LIMIT 10");
    $att->execute([$studentId]);
    $attendance = $att->fetchAll();
    
    // Get subjects
    $subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
} catch (PDOException $e) {
    $student = [];
    $allMarks = [];
    $average = 0;
    $studentSchedule = [];
    $attendance = [];
    $subjects = [];
}


$days = ['Mon' => 'ចន្ទ', 'Tue' => 'អង្គារ', 'Wed' => 'ពុធ', 'Thu' => 'ព្រហ', 'Fri' => 'សុក្រ', 'Sat' => 'សៅរ៍'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - ប្រព័ន្ធគ្រប់គ្រងពិន្ទុ</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="icon">🎓</div>
                <h2>Student Portal</h2>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="student_dashboard.php" class="active">
                        <span class="icon">📊</span>
                        ទំព័រដើម
                    </a>
                </li>
                <li>
                    <a href="../logout.php">
                        <span class="icon">🚪</span>
                        ចេញ
                    </a>
                </li>
            </ul>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>សូមស្វាគមន៍ <?php echo htmlspecialchars($studentName); ?>! 👋</h1>
                <p>
                    ថ្នាក់: <?php echo htmlspecialchars($student['class_name'] ?? ''); ?> - <?php echo htmlspecialchars($student['grade_level'] ?? ''); ?> |
                    គ្រូទទួលបន្ទុក: <?php echo htmlspecialchars($student['manage_section'] ?? ''); ?>
                </p>
            </div>
            
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">📚</div>
                    <h3><?php echo count($allMarks); ?></h3>
                    <p>ពិន្ទុ</p>
                </div>
                <div class="stat-card">
                    <div class="icon">⭐</div>
                    <h3><?php echo number_format($average, 1); ?>%</h3>
                    <p>មធ្យមភាគ</p>
                </div>
                <div class="stat-card">
                    <div class="icon">🏆</div>
                    <h3><?php echo getGrade($average); ?></h3>
                    <p>ក្រិត</p>
                </div>
                <div class="stat-card">
                    <div class="icon">📅</div>
                    <h3><?php echo count($studentSchedule); ?></h3>
                    <p>កាលវេលា</p>
                </div>
            </div>
            
            <!-- Marks -->
            <div class="content-card">
                <div class="content-card-header">
                    <h2>📝 ពិន្ទុប្រចាំ</h2>
                </div>
                
                <?php if (!empty($allMarks)): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>វិញ្ញាសា</th>
                                <th>ប្រភេទ</th>
                                <th>ពិន្ទុ</th>
                                <th>ក្រិត</th>
                                <th>ថ្ងៃ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allMarks as $mark): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($mark['exam_type']); ?></td>
                                    <td><?php echo floatval($mark['mark']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo getGradeClass($mark['mark']); ?>">
                                            <?php echo getGrade($mark['mark']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($mark['exam_date']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #999; padding: 30px;">គ្មានពិន្ទុ</p>
                <?php endif; ?>
            </div>
            
            <!-- Schedule -->
            <div class="content-card">
                <div class="content-card-header">
                    <h2>📅 កាលវេលាសិក្សា</h2>
                </div>
                
                <?php if (!empty($studentSchedule)): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ថ្ងៃ</th>
                                <th>វេលា</th>
                                <th>វិញ្ញាសា</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($studentSchedule as $sch): ?>
                                <tr>
                                    <td><?php echo $days[$sch['day_of_week']] ?? $sch['day_of_week']; ?></td>
                                    <td><?php echo date('H:i', strtotime($sch['schedule_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($sch['subject_name']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #999; padding: 30px;">គ្មានកាលវេលា</p>
                <?php endif; ?>
            </div>
            
            <!-- Attendance -->
            <div class="content-card">
                <div class="content-card-header">
                    <h2>📊 វត្តមាន</h2>
                </div>
                
                <?php if (!empty($attendance)): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ថ្ងៃ</th>
                                <th>ស្ថាន</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance as $att): ?>
                                <tr>
                                    <td><?php echo formatDate($att['date']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $att['status'] === 'Present' ? 'status-active' : ($att['status'] === 'Late' ? 'status-pending' : 'status-inactive'); ?>">
                                            <?php 
                                                if ($att['status'] === 'Present') echo 'មកទាន់';
                                                elseif ($att['status'] === 'Late') echo 'យឺត';
                                                else echo 'អ្នកលែងមក';
                                            ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #999; padding: 30px;">គ្មានទិន្នន័យ</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
