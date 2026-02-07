<?php
/**
 * Sync Teachers with Users - Create user accounts for each teacher
 */

$host = 'localhost';
$dbname = 'score_management';
$user = 'root';
$pass = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Teacher Account Sync</h1>";
    
    // Check teachers table
    $stmt = $pdo->query("SELECT COUNT(*) FROM teachers");
    $teacherCount = $stmt->fetchColumn();
    echo "<p>Teachers in database: <strong>$teacherCount</strong></p>";
    
    if ($teacherCount == 0) {
        echo "<p style='color:red'>No teachers found! Import database.sql first.</p>";
        exit;
    }
    
    // Get all teachers
    $teachers = $pdo->query("SELECT * FROM teachers")->fetchAll();
    
    $created = 0;
    $existing = 0;
    
    foreach ($teachers as $teacher) {
        // Check if user exists for this teacher (by matching ID)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role_id = 3");
        $stmt->execute([$teacher['id']]);
        $existingUser = $stmt->fetch();
        
        if (!$existingUser) {
            // Create user account for teacher
            $username = 'teacher_' . $teacher['id'];
            $password = password_hash('teacher123', PASSWORD_DEFAULT);
            
            try {
                $insert = $pdo->prepare("INSERT INTO users (id, username, password, role_id) VALUES (?, ?, ?, 3)");
                $insert->execute([$teacher['id'], $username, $password]);
                echo "<p style='color:green'>✅ Created: " . $teacher['name'] . " (ID: " . $teacher['id'] . ")</p>";
                $created++;
            } catch (PDOException $e) {
                // If insert fails, try updating
                echo "<p style='color:orange'>⚠️ " . $teacher['name'] . ": " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p style='color:blue'>ℹ️ Exists: " . $teacher['name'] . " (User: " . $existingUser['username'] . ")</p>";
            $existing++;
        }
    }
    
    echo "<hr>";
    echo "<h3>Summary: Created $created accounts, $existing already exist</h3>";
    
    echo "<h3>Teacher Login Credentials:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Username</th><th>Password</th></tr>";
    foreach ($teachers as $teacher) {
        echo "<tr>";
        echo "<td>" . $teacher['id'] . "</td>";
        echo "<td>" . $teacher['name'] . "</td>";
        echo "<td>teacher_" . $teacher['id'] . "</td>";
        echo "<td>teacher123</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p style='margin-top: 20px;'><a href='index.php' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<h1 style='color:red'>❌ Database Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p><strong>Solution:</strong> Import database.sql first using import_db.php</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sync Teachers</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #667eea; }
        h3 { color: #555; margin-top: 20px; }
        table { margin-top: 10px; }
        th { background: #667eea; color: white; }
        td { background: #f9f9f9; }
        a { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <?php echo isset($html_content) ? $html_content : ''; ?>
    </div>
</body>
</html>
