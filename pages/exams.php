<?php
require_once '../config/database.php';

if (!isAdmin() && !isTeacher()) {
    redirect('../index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $examName = sanitize($_POST['exam_name'] ?? '');
    $examType = $_POST['exam_type'] ?? '';
    $classId = intval($_POST['class_id'] ?? 0);
    $examDate = $_POST['exam_date'] ?? '';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO exams (exam_name, exam_type, class_id, exam_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$examName, $examType, $classId, $examDate]);
    } catch (PDOException $e) {}
}

try {
    $exams = $pdo->query("
        SELECT e.*, c.class_name, c.grade_level
        FROM exams e
        JOIN classes c ON e.class_id = c.id
        ORDER BY e.exam_date DESC
    ")->fetchAll();
    
    $classes = $pdo->query("SELECT * FROM classes ORDER BY class_name")->fetchAll();
} catch (PDOException $e) {
    $exams = [];
    $classes = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exams - Score System</title>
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
                <li><a href="marks.php"><span class="icon">📝</span> ពិន្ទុ</a></li>
                <li><a href="exams.php" class="active"><span class="icon">📋</span> តេស្ត៍</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>📋 តេស្ត៍</h1>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែមតេស្ត៍</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Type</th>
                            <th>Class</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($exam['exam_type']); ?></td>
                                <td><?php echo htmlspecialchars($exam['class_name'] . ' - ' . $exam['grade_level']); ?></td>
                                <td><?php echo $exam['exam_date'] ? formatDate($exam['exam_date']) : 'N/A'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div class="modal" id="examModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែមតេស្ត៍</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Exam Name *</label>
                        <input type="text" name="exam_name" required>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select name="exam_type" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="Monthly">Monthly</option>
                            <option value="Semester">Semester</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Class *</label>
                        <select name="class_id" required style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?php echo intval($class['id']); ?>"><?php echo htmlspecialchars($class['class_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="exam_date" required>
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
        function openModal() { document.getElementById('examModal').classList.add('active'); }
        function closeModal() { document.getElementById('examModal').classList.remove('active'); }
    </script>
</body>
</html>
