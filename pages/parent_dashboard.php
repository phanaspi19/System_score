<?php
require_once '../config/database.php';

if (!isParent()) {
    redirect('../index.php');
}

$parentId = $_SESSION['user_id'];
$parentName = $_SESSION['full_name'] ?? '';
$parentPhone = $_SESSION['phone'] ?? '';

// Get parent's children
try {
    $children = $pdo->prepare("
        SELECT s.*, c.class_name, c.grade_level, p.father_name, p.mother_name, p.phone as parent_phone
        FROM students s
        JOIN classes c ON s.class_id = c.id
        JOIN parents p ON s.parent_id = p.id
        WHERE LOWER(REPLACE(p.father_name, ' ', '')) = ?
    ");
    $children->execute([strtolower(str_replace(' ', '', $parentName))]);
    $students = $children->fetchAll();
    
    // Get marks for each child
    foreach ($students as &$student) {
        $studentId = $student['id'];
        $marks = $pdo->prepare("
            SELECT m.*, sub.subject_name, e.exam_name, e.exam_type
            FROM marks m
            JOIN subjects sub ON m.subject_id = sub.id
            JOIN exams e ON m.exam_id = e.id
            WHERE m.student_id = ?
            ORDER BY e.exam_date DESC
        ");
        $marks->execute([$studentId]);
        $student['marks'] = $marks->fetchAll();
        
        // Calculate average
        $avg = $pdo->prepare("SELECT AVG(mark) FROM marks WHERE student_id = ?");
        $avg->execute([$studentId]);
        $student['average'] = floatval($avg->fetchColumn() ?? 0);
        
        // Get attendance
        $att = $pdo->prepare("SELECT * FROM student_attendance WHERE student_id = ? ORDER BY date DESC LIMIT 10");
        $att->execute([$studentId]);
        $student['attendance'] = $att->fetchAll();
    }
} catch (PDOException $e) {
    $students = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard - ប្រព័ន្ធគ្រប់គ្រងពិន្ទុ</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="icon">🎓</div>
                <h2>Parent Portal</h2>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="parent_dashboard.php" class="active">
                        <span class="icon">👨‍👩‍👧</span>
                        កូនៗ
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
                <h1>សូមស្វាគមន៍ <?php echo htmlspecialchars($parentName); ?>! 👋</h1>
                <p>លេខទូរស័ព្ទ: <?php echo htmlspecialchars($parentPhone); ?></p>
            </div>
            
            <?php if (empty($students)): ?>
                <div class="content-card">
                    <p style="text-align: center; color: #999; padding: 50px;">
                        គ្មានទិន្នន័យកូន
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <div class="content-card">
                        <div class="content-card-header">
                            <h2>👨‍🎓 <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h2>
                            <span class="status-badge status-active">
                                <?php echo htmlspecialchars($student['class_name'] . ' - ' . $student['grade_level']); ?>
                            </span>
                        </div>
                        
                        <div class="stats-grid" style="margin-bottom: 20px;">
                            <div class="stat-card">
                                <div class="icon">📚</div>
                                <h3><?php echo count($student['marks'] ?? []); ?></h3>
                                <p>ពិន្ទុ</p>
                            </div>
                            <div class="stat-card">
                                <div class="icon">⭐</div>
                                <h3><?php echo number_format($student['average'], 1); ?>%</h3>
                                <p>មធ្យមភាគ</p>
                            </div>
                            <div class="stat-card">
                                <div class="icon">🏆</div>
                                <h3><?php echo getGrade($student['average']); ?></h3>
                                <p>ក្រិត</p>
                            </div>
                        </div>
                        
                        <?php if (!empty($student['marks'])): ?>
                            <h4 style="margin-bottom: 15px; color: var(--primary-color);">📝 ពិន្ទុប្រចាំខែ</h4>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>វិញ្ញាសា</th>
                                        <th>ប្រភេទតេស្ត៍</th>
                                        <th>ពិន្ទុ</th>
                                        <th>ក្រិត</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($student['marks'] as $mark): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                            <td><?php echo htmlspecialchars($mark['exam_type']); ?></td>
                                            <td><?php echo floatval($mark['mark']); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo getGradeClass($mark['mark']); ?>">
                                                    <?php echo getGrade($mark['mark']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                        
                        <?php if (!empty($student['attendance'])): ?>
                            <h4 style="margin: 20px 0 15px; color: var(--primary-color);">📅 វត្តមាន</h4>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ថ្ងៃ</th>
                                        <th>ស្ថាន</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($student['attendance'] as $att): ?>
                                        <tr>
                                            <td><?php echo formatDate($att['date']); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $att['status'] === 'Present' ? 'status-active' : ($att['status'] === 'Late' ? 'status-pending' : 'status-inactive'); ?>">
                                                    <?php echo $att['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
