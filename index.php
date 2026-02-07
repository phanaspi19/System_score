<?php
/**
 * Score Management System - Login Page
 */

session_start();

$error = '';
$success = '';

// Database connection
$host = 'localhost';
$dbname = 'score_management';
$username = 'root';
$password = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $error = "Database Error: " . $e->getMessage();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    $login_type = $_POST['login_type'] ?? 'admin';
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $class = trim($_POST['class_name'] ?? '');
    $phone = trim($_POST['parent_phone'] ?? '');
    
    // Debug: Log the received data
    error_log("Login type: $login_type, User: $user, Pass: $pass, Class: $class, Phone: $phone");
    
    if ($login_type === 'admin') {
        // Admin login
        if (empty($user) || empty($pass)) {
            $error = 'Please enter username and password';
        } else {
            $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM users u 
                                  JOIN roles r ON u.role_id = r.id 
                                  WHERE u.username = ? AND r.role_name = 'Admin'");
            $stmt->execute([$user]);
            $userData = $stmt->fetch();
            
            if ($userData && ($pass === 'admin123' || password_verify($pass, $userData['password']))) {
                $_SESSION['user_id'] = $userData['id'];
                $_SESSION['username'] = $userData['username'];
                $_SESSION['full_name'] = $userData['username'];
                $_SESSION['role_name'] = 'Admin';
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password!';
            }
        }
    } elseif ($login_type === 'teacher') {
        // Teacher login - can use ID or Username
        if (empty($user) || empty($pass)) {
            $error = 'Please enter Teacher ID/Username and password';
        } else {
            $userData = null;
            
            // Check if input is numeric (ID login)
            if (is_numeric($user)) {
                $stmt = $pdo->prepare("SELECT u.*, r.role_name, t.name as full_name 
                                      FROM users u 
                                      JOIN roles r ON u.role_id = r.id 
                                      LEFT JOIN teachers t ON u.id = t.id
                                      WHERE u.id = ? AND r.role_name = 'Teacher'");
                $stmt->execute([$user]);
                $userData = $stmt->fetch();
            } else {
                // Username login
                $stmt = $pdo->prepare("SELECT u.*, r.role_name, t.name as full_name 
                                      FROM users u 
                                      JOIN roles r ON u.role_id = r.id 
                                      LEFT JOIN teachers t ON u.id = t.id
                                      WHERE u.username = ? AND r.role_name = 'Teacher'");
                $stmt->execute([$user]);
                $userData = $stmt->fetch();
            }
            
            if ($userData && ($pass === 'teacher123' || password_verify($pass, $userData['password']))) {
                $_SESSION['user_id'] = $userData['id'];
                $_SESSION['username'] = $userData['username'];
                $_SESSION['full_name'] = $userData['full_name'] ?? $userData['username'];
                $_SESSION['role_name'] = 'Teacher';
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid Teacher ID/Username or password!';
            }
        }
    } elseif ($login_type === 'student') {
        // Student login: name / class
        if (empty($user) || empty($class)) {
            $error = 'Please enter your name and class';
        } else {
            $parts = explode(' ', $user, 2);
            $firstName = $parts[0] ?? '';
            $lastName = $parts[1] ?? '';
            
            $stmt = $pdo->prepare("SELECT s.*, c.class_name FROM students s 
                                  JOIN classes c ON s.class_id = c.id 
                                  WHERE s.first_name = ? AND s.last_name = ? AND c.class_name = ?");
            $stmt->execute([$firstName, $lastName, $class]);
            $student = $stmt->fetch();
            
            if ($student) {
                $_SESSION['user_id'] = $student['id'];
                $_SESSION['full_name'] = $student['first_name'] . ' ' . $student['last_name'];
                $_SESSION['class_name'] = $student['class_name'];
                $_SESSION['role_name'] = 'Student';
                header('Location: pages/student_dashboard.php');
                exit;
            } else {
                $error = 'Student not found! Check name and class.';
            }
        }
    } elseif ($login_type === 'parent') {
        // Parent login: father name / phone
        if (empty($user) || empty($phone)) {
            $error = 'Please enter father name and phone';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM parents WHERE father_name = ? AND phone = ?");
            $stmt->execute([$user, $phone]);
            $parent = $stmt->fetch();
            
            if ($parent) {
                $_SESSION['user_id'] = $parent['id'];
                $_SESSION['full_name'] = $parent['father_name'];
                $_SESSION['phone'] = $parent['phone'];
                $_SESSION['role_name'] = 'Parent';
                header('Location: pages/parent_dashboard.php');
                exit;
            } else {
                $error = 'Parent not found! Check father name and phone.';
            }
        }
    }
}

$loginType = $_POST['login_type'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Score Management System - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="decoration decoration-1"></div>
    <div class="decoration decoration-2"></div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="icon">🎓</div>
                <h1>Score Management System</h1>
                <p>Login to continue</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <!-- Login Type Tabs -->
            <div style="display: flex; justify-content: center; gap: 8px; margin-bottom: 25px; flex-wrap: wrap;">
                <button type="button" class="login-tab <?php echo $loginType === 'admin' ? 'active' : ''; ?>" data-type="admin" onclick="switchLoginType('admin')">👨‍💼 Admin</button>
                <button type="button" class="login-tab <?php echo $loginType === 'teacher' ? 'active' : ''; ?>" data-type="teacher" onclick="switchLoginType('teacher')">👨‍🏫 Teacher</button>
                <button type="button" class="login-tab <?php echo $loginType === 'student' ? 'active' : ''; ?>" data-type="student" onclick="switchLoginType('student')">👨‍🎓 Student</button>
                <button type="button" class="login-tab <?php echo $loginType === 'parent' ? 'active' : ''; ?>" data-type="parent" onclick="switchLoginType('parent')">👨‍👩‍👧 Parent</button>
            </div>
            
            <form method="POST" action="" id="loginForm">
                <input type="hidden" name="login_type" id="loginType" value="<?php echo htmlspecialchars($loginType); ?>">
                
                <!-- Username/ID Field -->
                <div class="form-group">
                    <label for="username" id="usernameLabel">
                        <?php 
                        if ($loginType === 'student') echo 'Full Name (Firstname Lastname)';
                        elseif ($loginType === 'parent') echo 'Father Name';
                        elseif ($loginType === 'teacher') echo 'Teacher ID or Username';
                        else echo 'Username';
                        ?>
                    </label>
                    <input type="text" id="username" name="username" placeholder="<?php 
                        if ($loginType === 'student') echo 'e.g. Sok Sreymom';
                        elseif ($loginType === 'parent') echo 'e.g. Mr. Sok';
                        elseif ($loginType === 'teacher') echo 'e.g. 1 or teacher_1';
                        else echo 'Enter username';
                    ?>" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                
                <!-- Password Field -->
                <div class="form-group" id="passwordGroup" style="<?php echo in_array($loginType, ['student', 'parent']) ? 'display: none;' : ''; ?>">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password">
                </div>
                
                <!-- Class Field (Student) -->
                <div class="form-group" id="classGroup" style="<?php echo $loginType !== 'student' ? 'display: none;' : ''; ?>">
                    <label for="class_name">Class</label>
                    <input type="text" id="class_name" name="class_name" placeholder="e.g. 12A" value="<?php echo htmlspecialchars($_POST['class_name'] ?? ''); ?>">
                </div>
                
                <!-- Parent Phone Field -->
                <div class="form-group" id="phoneGroup" style="<?php echo $loginType !== 'parent' ? 'display: none;' : ''; ?>">
                    <label for="parent_phone">Phone</label>
                    <input type="text" id="parent_phone" name="parent_phone" placeholder="e.g. 012-111-001" value="<?php echo htmlspecialchars($_POST['parent_phone'] ?? ''); ?>">
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                <p style="margin: 5px 0; font-size: 13px; color: #666;"><strong>Demo Accounts:</strong></p>
                <p style="margin: 3px 0; font-size: 12px; color: #888;">Admin: admin / admin123</p>
                <p style="margin: 3px 0; font-size: 12px; color: #888;">Teacher: ID:1 or teacher_1 / teacher123</p>
                <p style="margin: 3px 0; font-size: 12px; color: #888;">Student: Sok Sreymom / 12A</p>
                <p style="margin: 3px 0; font-size: 12px; color: #888;">Parent: Mr. Sok / 012-111-001</p>
            </div>
        </div>
    </div>
    
    <script>
        function switchLoginType(type) {
            document.getElementById('loginType').value = type;
            
            // Update tabs
            document.querySelectorAll('.login-tab').forEach(tab => {
                tab.classList.remove('active');
                if (tab.dataset.type === type) {
                    tab.classList.add('active');
                }
            });
            
            // Update form fields
            const usernameLabel = document.getElementById('usernameLabel');
            const usernameInput = document.getElementById('username');
            const passwordGroup = document.getElementById('passwordGroup');
            const classGroup = document.getElementById('classGroup');
            const phoneGroup = document.getElementById('phoneGroup');
            
            if (type === 'student') {
                usernameLabel.textContent = 'Full Name (Firstname Lastname)';
                usernameInput.placeholder = 'e.g. Sok Sreymom';
                passwordGroup.style.display = 'none';
                classGroup.style.display = 'block';
                phoneGroup.style.display = 'none';
                usernameInput.required = false;
                passwordGroup.querySelector('input').required = false;
            } else if (type === 'parent') {
                usernameLabel.textContent = 'Father Name';
                usernameInput.placeholder = 'e.g. Mr. Sok';
                passwordGroup.style.display = 'none';
                classGroup.style.display = 'none';
                phoneGroup.style.display = 'block';
                usernameInput.required = false;
                passwordGroup.querySelector('input').required = false;
            } else if (type === 'teacher') {
                usernameLabel.textContent = 'Teacher ID or Username';
                usernameInput.placeholder = 'e.g. 1 or teacher_1';
                passwordGroup.style.display = 'block';
                classGroup.style.display = 'none';
                phoneGroup.style.display = 'none';
                usernameInput.required = false;
                passwordGroup.querySelector('input').required = false;
            } else {
                usernameLabel.textContent = 'Username';
                usernameInput.placeholder = 'Enter username';
                passwordGroup.style.display = 'block';
                classGroup.style.display = 'none';
                phoneGroup.style.display = 'none';
                usernameInput.required = false;
                passwordGroup.querySelector('input').required = false;
            }
        }
    </script>
</body>
</html>
