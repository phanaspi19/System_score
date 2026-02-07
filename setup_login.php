<?php
/**
 * Setup Login - Direct test
 */

$host = 'localhost';
$dbname = 'score_management';
$user = 'root';
$pass = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Database Connected ✅</h1>";
    
    // Check if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color:red'>❌ Users table not found! Import database.sql first.</p>";
        exit;
    }
    
    echo "<p>✅ Users table exists</p>";
    
    // Check users
    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll();
    
    echo "<h3>Users in database:</h3>";
    if (empty($users)) {
        echo "<p style='color:red'>❌ No users found! Inserting test users...</p>";
        
        // Insert roles
        $pdo->query("INSERT INTO roles (role_name) VALUES ('Admin'), ('Student'), ('Teacher'), ('Parent') ON DUPLICATE KEY UPDATE role_name=role_name");
        
        // Insert admin user with password 'admin123'
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->query("INSERT INTO users (username, password, role_id) VALUES ('admin', '$adminPass', 1) ON DUPLICATE KEY UPDATE username='admin'");
        
        // Insert teacher user with password 'teacher123'
        $teacherPass = password_hash('teacher123', PASSWORD_DEFAULT);
        $pdo->query("INSERT INTO users (username, password, role_id) VALUES ('teacher', '$teacherPass', 3) ON DUPLICATE KEY UPDATE username='teacher'");
        
        echo "<p style='color:green'>✅ Test users inserted!</p>";
    } else {
        echo "<pre>";
        print_r($users);
        echo "</pre>";
    }
    
    // Test login
    if (isset($_POST['test_login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.username = ?");
        $stmt->execute([$username]);
        $userData = $stmt->fetch();
        
        if ($userData && password_verify($password, $userData['password'])) {
            echo "<p style='color:green; font-size: 20px;'>✅ LOGIN SUCCESSFUL!</p>";
            echo "<p>Role: " . $userData['role_name'] . "</p>";
        } else {
            echo "<p style='color:red; font-size: 20px;'>❌ LOGIN FAILED</p>";
            if ($userData) {
                echo "<p>User found but password doesn't match!</p>";
                echo "<p>Stored hash: " . $userData['password'] . "</p>";
            } else {
                echo "<p>User not found!</p>";
            }
        }
    }
    
} catch (PDOException $e) {
    echo "<h1 style='color:red'>Database Error ❌</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; border-radius: 10px; max-width: 400px; margin: 20px auto; }
        input { width: 100%; padding: 10px; margin: 5px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        h1, h3 { text-align: center; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Test Login</h3>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" value="admin">
            <input type="password" name="password" placeholder="Password" value="admin123">
            <button type="submit" name="test_login">Test Login</button>
        </form>
    </div>
</body>
</html>
