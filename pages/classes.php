<?php
require_once '../config/database.php';

if (!isAdmin()) {
    redirect('../index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $className = sanitize($_POST['class_name'] ?? '');
    $subProgramId = intval($_POST['sub_program_id'] ?? 0);
    $classTypeId = intval($_POST['class_type_id'] ?? 0);
    $gradeLevel = sanitize($_POST['grade_level'] ?? '');
    $manageSection = sanitize($_POST['manage_section'] ?? '');
    
    try {
        $stmt = $pdo->prepare("INSERT INTO classes (class_name, sub_program_id, class_type_id, grade_level, manage_section) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$className, $subProgramId, $classTypeId, $gradeLevel, $manageSection]);
    } catch (PDOException $e) {}
}

try {
    $classes = $pdo->query("
        SELECT c.*, sp.sub_program_name, ct.type_name
        FROM classes c
        JOIN sub_programs sp ON c.sub_program_id = sp.id
        JOIN class_types ct ON c.class_type_id = ct.id
        ORDER BY c.class_name
    ")->fetchAll();
    
    $subPrograms = $pdo->query("SELECT * FROM sub_programs ORDER BY sub_program_name")->fetchAll();
    $classTypes = $pdo->query("SELECT * FROM class_types ORDER BY type_name")->fetchAll();
} catch (PDOException $e) {
    $classes = [];
    $subPrograms = [];
    $classTypes = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes - Score System</title>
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
                <li><a href="teachers.php"><span class="icon">👨‍🏫</span> គ្រូ</a></li>
                <li><a href="classes.php" class="active"><span class="icon">🏫</span> ថ្នាក់</a></li>
                <li><a href="subjects.php"><span class="icon">📚</span> វិញ្ញាសា</a></li>
                <li><a href="marks.php"><span class="icon">📝</span> ពិន្ទុ</a></li>
                <li><a href="exams.php"><span class="icon">📋</span> តេស្ត៍</a></li>
                <li><a href="reports.php"><span class="icon">📈</span> របាយការណ៍</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>🏫 គ្រប់គ្រងថ្នាក់</h1>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>បន្ថែមថ្នាក់</h2>
                    <button class="btn-add" onclick="openModal()">+ បន្ថែម</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Program</th>
                            <th>Type</th>
                            <th>Grade</th>
                            <th>Teacher</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($class['sub_program_name']); ?></td>
                                <td><?php echo htmlspecialchars($class['type_name']); ?></td>
                                <td><?php echo htmlspecialchars($class['grade_level']); ?></td>
                                <td><?php echo htmlspecialchars($class['manage_section']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div class="modal" id="classModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>បន្ថែមថ្នាក់</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Class Name *</label>
                        <input type="text" name="class_name" placeholder="e.g. 12A" required>
                    </div>
                    <div class="form-group">
                        <label>Program</label>
                        <select name="sub_program_id" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <?php foreach ($subPrograms as $sp): ?>
                                <option value="<?php echo intval($sp['id']); ?>"><?php echo htmlspecialchars($sp['sub_program_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select name="class_type_id" style="width: 100%; padding: 15px; border: 2px solid #ffe5e5; border-radius: 15px;">
                            <?php foreach ($classTypes as $ct): ?>
                                <option value="<?php echo intval($ct['id']); ?>"><?php echo htmlspecialchars($ct['type_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Grade Level</label>
                        <input type="text" name="grade_level" placeholder="e.g. 12 ពិត">
                    </div>
                    <div class="form-group">
                        <label>Manage Section</label>
                        <input type="text" name="manage_section" placeholder="e.g. Mr. Kem">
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
        function openModal() { document.getElementById('classModal').classList.add('active'); }
        function closeModal() { document.getElementById('classModal').classList.remove('active'); }
    </script>
</body>
</html>
