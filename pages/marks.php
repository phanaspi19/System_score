<?php
require_once '../config/database.php';

if (!isLoggedIn() || isStudent() || isParent()) {
    redirect('../index.php');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $studentId = intval($_POST['student_id'] ?? 0);
    $examId = intval($_POST['exam_id'] ?? 0);
    $subjectId = intval($_POST['subject_id'] ?? 0);
    $mark = floatval($_POST['mark'] ?? 0);
    
    if ($studentId > 0 && $examId > 0 && $subjectId > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO marks (student_id, exam_id, subject_id, mark) VALUES (?, ?, ?, ?)");
            $stmt->execute([$studentId, $examId, $subjectId, $mark]);
            $message = 'Mark added successfully!';
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

try {
    $marks = $pdo->query("
        SELECT m.*, CONCAT(s.first_name, ' ', s.last_name) as student_name, sub.subject_name, e.exam_name, c.class_name
        FROM marks m
        JOIN students s ON m.student_id = s.id
        JOIN subjects sub ON m.subject_id = sub.id
        JOIN exams e ON m.exam_id = e.id
        JOIN classes c ON s.class_id = c.id
        ORDER BY m.id DESC
    ")->fetchAll();
    
    $students = $pdo->query("SELECT s.id, CONCAT(s.first_name, ' ', s.last_name) as name, c.class_name FROM students s JOIN classes c ON s.class_id = c.id ORDER BY name")->fetchAll();
    $exams = $pdo->query("SELECT * FROM exams ORDER BY exam_date DESC")->fetchAll();
    $subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
} catch (PDOException $e) {
    $marks = [];
    $students = [];
    $exams = [];
    $subjects = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks - Score System</title>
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
                <?php if (isAdmin()): ?>
                <li><a href="students.php"><span class="icon">👨‍🎓</span> សិស្ស</a></li>
                <li><a href="teachers.php"><span class="icon">👨‍🏫</span> គ្រូ</a></li>
                <li><a href="classes.php"><span class="icon">🏫</span> ថ្នាក់</a></li>
                <li><a href="subjects.php"><span class="icon">📚</span> វិញ្ញាសា</a></li>
                <?php endif; ?>
                <li><a href="marks.php" class="active"><span class="icon">📝</span> ពិន្ទុ</a></li>
                <li><a href="exams.php"><span class="icon">📋</span> តេស្ត៍</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>📝 ពិន្ទុ</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="error-message" style="background: <?php echo $messageType === 'success' ? '#e8f5e9' : '#ffebee'; ?>;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែមពិន្ទុ</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Exam</th>
                            <th>Subject</th>
                            <th>Mark</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($marks as $mark): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($mark['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($mark['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($mark['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                <td><?php echo floatval($mark['mark']); ?></td>
                                <td><span class="status-badge <?php echo floatval($mark['mark']) >= 80 ? 'status-active' : (floatval($mark['mark']) >= 60 ? 'status-pending' : 'status-inactive'); ?>"><?php echo getGrade($mark['mark']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div class="modal" id="markModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែមពិន្ទុ</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Student *</label>
                        <select name="student_id" required style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="">Select Student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo intval($student['id']); ?>"><?php echo htmlspecialchars($student['name'] . ' (' . $student['class_name'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Exam *</label>
                        <select name="exam_id" required style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="">Select Exam</option>
                            <?php foreach ($exams as $exam): ?>
                                <option value="<?php echo intval($exam['id']); ?>"><?php echo htmlspecialchars($exam['exam_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Subject *</label>
                        <select name="subject_id" required style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="">Select Subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo intval($subject['id']); ?>"><?php echo htmlspecialchars($subject['subject_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mark (0-100) *</label>
                        <input type="number" name="mark" min="0" max="100" step="0.01" placeholder="0.00" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openModal() { document.getElementById('markModal').classList.add('active'); }
        function closeModal() { document.getElementById('markModal').classList.remove('active'); }
    </script>
</body>
</html>
