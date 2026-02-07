<?php
require_once '../config/database.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $firstName = sanitize($_POST['first_name'] ?? '');
                $lastName = sanitize($_POST['last_name'] ?? '');
                $dob = $_POST['dob'] ?? '';
                $gender = $_POST['gender'] ?? '';
                $classId = intval($_POST['class_id'] ?? 0);
                
                $fatherName = sanitize($_POST['father_name'] ?? '');
                $motherName = sanitize($_POST['mother_name'] ?? '');
                
                if (empty($firstName) || empty($lastName) || $classId === 0) {
                    $message = 'Please fill in required fields';
                    $messageType = 'error';
                } else {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO students (first_name, last_name, dob, gender, class_id, father_name, mother_name) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$firstName, $lastName, $dob, $gender, $classId, $fatherName, $motherName]);
                        $message = 'Student added successfully!';
                        $messageType = 'success';
                    } catch (PDOException $e) {
                        $message = 'Error adding student: ' . $e->getMessage();
                        $messageType = 'error';
                    }
                }
                break;
                
            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if ($id > 0) {
                    try {
                        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
                        $stmt->execute([$id]);
                        $message = 'Student deleted successfully!';
                        $messageType = 'success';
                    } catch (PDOException $e) {
                        $message = 'Error deleting student: ' . $e->getMessage();
                        $messageType = 'error';
                    }
                }
                break;
        }
    }
}

// Get all students
try {
    $students = $pdo->query("
        SELECT s.*, c.class_name, c.grade_level, p.father_name, p.mother_name
        FROM students s
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN parents p ON s.parent_id = p.id
        ORDER BY s.id DESC
    ")->fetchAll();
    
    $classes = $pdo->query("SELECT * FROM classes ORDER BY class_name")->fetchAll();
    $parents = $pdo->query("SELECT * FROM parents ORDER BY father_name")->fetchAll();
} catch (PDOException $e) {
    $students = [];
    $classes = [];
    $parents = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Score System</title>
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
                <li><a href="students.php" class="active"><span class="icon">👨‍🎓</span> សិស្ស</a></li>
                <li><a href="teachers.php"><span class="icon">👨‍🏫</span> គ្រូ</a></li>
                <li><a href="classes.php"><span class="icon">🏫</span> ថ្នាក់</a></li>
                <li><a href="subjects.php"><span class="icon">📚</span> វិញ្ញាសា</a></li>
                <li><a href="marks.php"><span class="icon">📝</span> ពិន្ទុ</a></li>
                <li><a href="exams.php"><span class="icon">📋</span> តេស្ត៍</a></li>
                <li><a href="reports.php"><span class="icon">📈</span> របាយការណ៍</a></li>
                <li><a href="settings.php"><span class="icon">⚙️</span> ការកំណត់</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>👨‍🎓 គ្រប់គ្រងសិស្ស</h1>
                <p>Manage student records</p>
            </div>
            
            <?php if ($message): ?>
                <div class="error-message" style="background: <?php echo $messageType === 'success' ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo $messageType === 'success' ? '#4caf50' : '#f44336'; ?>;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែមសិស្សថ្មី</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <?php if (!empty($students)): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ឈ្មោះ</th>
                                <th>ថ្ងៃកំណើត</th>
                                <th>ភេទ</th>
                                <th>ថ្នាក់</th>
                                <th>ឪពុក</th>
                                <th>ម្តាយ</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): 
                                if (empty($student) || !isset($student['id'])) continue;
                            ?>
                                <tr>
                                    <td>#<?php echo intval($student['id']); ?></td>
                                    <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo $student['dob'] ? formatDate($student['dob']) : 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                    <td><?php echo htmlspecialchars($student['class_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['father_name'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($student['mother_name'] ?? ''); ?></td>
                                    <td class="actions">
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo intval($student['id']); ?>">
                                            <button type="submit" class="btn-delete">លុប</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #999; padding: 50px;">No students found</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <div class="modal" id="studentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែមសិស្ស</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" placeholder="e.g. Sok" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" placeholder="e.g. Sreymom" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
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
                        <label>Father Name</label>
                        <input type="text" name="father_name" placeholder="e.g. Sok Sok">
                    </div>
                    <div class="form-group">
                        <label>Mother Name</label>
                        <input type="text" name="mother_name" placeholder="e.g. Yan Yan">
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
        function openModal() { document.getElementById('studentModal').classList.add('active'); }
        function closeModal() { document.getElementById('studentModal').classList.remove('active'); }
        document.getElementById('studentModal').addEventListener('click', function(e) { if (e.target === this) closeModal(); });
    </script>
</body>
</html>
