<?php
require_once '../config/database.php';

if (!isAdmin() && !isTeacher()) {
    redirect('../index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $studentId = intval($_POST['student_id'] ?? 0);
    $subjectId = intval($_POST['subject_id'] ?? 0);
    $classId = intval($_POST['class_id'] ?? 0);
    $time = $_POST['schedule_time'] ?? '';
    $day = $_POST['day_of_week'] ?? '';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO student_schedule (student_id, subject_id, class_id, schedule_time, day_of_week) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$studentId, $subjectId, $classId, $time, $day]);
    } catch (PDOException $e) {}
}

try {
    $schedule = $pdo->query("
        SELECT ss.*, CONCAT(s.first_name, ' ', s.last_name) as student_name, sub.subject_name, c.class_name
        FROM student_schedule ss
        JOIN students s ON ss.student_id = s.id
        JOIN subjects sub ON ss.subject_id = sub.id
        JOIN classes c ON ss.class_id = c.id
        ORDER BY FIELD(ss.day_of_week, 'Mon','Tue','Wed','Thu','Fri','Sat'), ss.schedule_time
    ")->fetchAll();
    
    $students = $pdo->query("SELECT s.id, CONCAT(s.first_name, ' ', s.last_name) as name FROM students s ORDER BY name")->fetchAll();
    $subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
    $classes = $pdo->query("SELECT * FROM classes ORDER BY class_name")->fetchAll();
} catch (PDOException $e) {
    $schedule = [];
    $students = [];
    $subjects = [];
    $classes = [];
}

$days = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule - Score System</title>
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
                <li><a href="schedule.php" class="active"><span class="icon">🕐</span> កាលវេលា</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>🕐 កាលវេលាសិក្សា</h1>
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
                            <th>Subject</th>
                            <th>Day</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedule as $sch): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($sch['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($sch['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($sch['subject_name']); ?></td>
                                <td><?php echo $days[$sch['day_of_week']] ?? $sch['day_of_week']; ?></td>
                                <td><?php echo date('H:i', strtotime($sch['schedule_time'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div class="modal" id="schModal">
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
                        <label>Class *</label>
                        <select name="class_id" required style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?php echo intval($class['id']); ?>"><?php echo htmlspecialchars($class['class_name']); ?></option>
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
                        <label>Day</label>
                        <select name="day_of_week" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="Mon">Monday</option>
                            <option value="Tue">Tuesday</option>
                            <option value="Wed">Wednesday</option>
                            <option value="Thu">Thursday</option>
                            <option value="Fri">Friday</option>
                            <option value="Sat">Saturday</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Time</label>
                        <input type="time" name="schedule_time">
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
        function openModal() { document.getElementById('schModal').classList.add('active'); }
        function closeModal() { document.getElementById('schModal').classList.remove('active'); }
    </script>
</body>
</html>
