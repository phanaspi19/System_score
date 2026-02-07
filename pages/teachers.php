<?php
require_once '../config/database.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = sanitize($_POST['name'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($name)) {
        $message = 'Please enter teacher name';
        $messageType = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO teachers (name, gender, phone, email) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $gender, $phone, $email]);
            $message = 'Teacher added successfully!';
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

try {
    $teachers = $pdo->query("SELECT * FROM teachers ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    $teachers = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers - Score System</title>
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
                <li><a href="students.php"><span class="icon">👨‍🎓</span> សិស្ស</a></li>
                <li><a href="teachers.php" class="active"><span class="icon">👨‍🏫</span> គ្រូ</a></li>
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
                <h1>👨‍🏫 គ្រប់គ្រងគ្រូ</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="error-message" style="background: <?php echo $messageType === 'success' ? '#e8f5e9' : '#ffebee'; ?>;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែមគ្រូ</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $teacher): ?>
                            <tr>
                                <td>#<?php echo intval($teacher['id']); ?></td>
                                <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                                <td><?php echo htmlspecialchars($teacher['gender']); ?></td>
                                <td><?php echo htmlspecialchars($teacher['phone']); ?></td>
                                <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div class="modal" id="teacherModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែមគ្រូ</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email">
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
        function openModal() { document.getElementById('teacherModal').classList.add('active'); }
        function closeModal() { document.getElementById('teacherModal').classList.remove('active'); }
    </script>
</body>
</html>
