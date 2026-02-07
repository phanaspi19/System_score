<?php
require_once '../config/database.php';

if (!isAdmin()) {
    redirect('../index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $subjectName = sanitize($_POST['subject_name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    try {
        $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, description) VALUES (?, ?)");
        $stmt->execute([$subjectName, $description]);
    } catch (PDOException $e) {}
}

try {
    $subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
} catch (PDOException $e) {
    $subjects = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects - Score System</title>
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
                <li><a href="subjects.php" class="active"><span class="icon">📚</span> វិញ្ញាសា</a></li>
                <li><a href="marks.php"><span class="icon">📝</span> ពិន្ទុ</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>📚 វិញ្ញាសា</h1>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែម</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Subject</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?php echo intval($subject['id']); ?></td>
                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                <td><?php echo htmlspecialchars($subject['description'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div class="modal" id="subModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែម</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Subject Name *</label>
                        <input type="text" name="subject_name" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description">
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
        function openModal() { document.getElementById('subModal').classList.add('active'); }
        function closeModal() { document.getElementById('subModal').classList.remove('active'); }
    </script>
</body>
</html>
