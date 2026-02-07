<?php
require_once '../config/database.php';

if (!isAdmin() && !isTeacher()) {
    redirect('../index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $studentId = intval($_POST['student_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $status = $_POST['status'] ?? '';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO student_attendance (student_id, date, status) VALUES (?, ?, ?)");
        $stmt->execute([$studentId, $date, $status]);
    } catch (PDOException $e) {}
}

try {
    $attendance = $pdo->query("
        SELECT a.*, CONCAT(s.first_name, ' ', s.last_name) as student_name, c.class_name
        FROM student_attendance a
        JOIN students s ON a.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        ORDER BY a.date DESC, s.last_name
    ")->fetchAll();
    
    $students = $pdo->query("SELECT s.id, CONCAT(s.first_name, ' ', s.last_name) as name FROM students s ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    $attendance = [];
    $students = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Score System</title>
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
                <li><a href="attendance.php" class="active"><span class="icon">📅</span> វត្តមាន</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>📅 វត្តមាន</h1>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែម</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance as $att): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($att['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($att['class_name']); ?></td>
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
            </div>
        </main>
    </div>
    
    <div class="modal" id="attModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែម</h2>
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
                                <option value="<?php echo intval($student['id']); ?>"><?php echo htmlspecialchars($student['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                            <option value="Late">Late</option>
                        </select>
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
        function openModal() { document.getElementById('attModal').classList.add('active'); }
        function closeModal() { document.getElementById('attModal').classList.remove('active'); }
    </script>
</body>
</html>
