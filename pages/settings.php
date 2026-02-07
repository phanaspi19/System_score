<?php
require_once '../config/database.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$message = '';
$messageType = '';

// Handle profile picture upload
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/profile/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileExt = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (in_array($fileExt, $allowedExts)) {
        $newFileName = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $stmt->execute([$newFileName, $_SESSION['user_id']]);
                $message = 'Profile picture uploaded successfully!';
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Error saving profile picture';
                $messageType = 'error';
            }
        } else {
            $message = 'Error uploading file';
            $messageType = 'error';
        }
    } else {
        $message = 'Invalid file type. Only JPG, PNG, GIF allowed.';
        $messageType = 'error';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_settings'])) {
        foreach ($_POST as $key => $value) {
            if ($key !== 'update_settings') {
                try {
                    $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
                    $stmt->execute([$value, $key]);
                } catch (PDOException $e) {}
            }
        }
        $message = 'Settings updated successfully!';
        $messageType = 'success';
    }
    
    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if ($currentPassword && $newPassword && $newPassword === $confirmPassword) {
            try {
                $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($currentPassword, $user['password'])) {
                    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed, $_SESSION['user_id']]);
                    $message = 'Password changed successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Current password is incorrect';
                    $messageType = 'error';
                }
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = 'Passwords do not match';
            $messageType = 'error';
        }
    }
}

try {
    $settings = [];
    $stmt = $pdo->query("SELECT * FROM settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
    $user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $user->execute([$_SESSION['user_id']]);
    $currentUser = $user->fetch() ?? [];
} catch (PDOException $e) {
    $settings = [];
    $currentUser = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Score System</title>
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
                <li><a href="settings.php" class="active"><span class="icon">⚙️</span> ការកំណត់</a></li>
            </ul>
            
            <form action="../logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 ចេញ</button>
            </form>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>⚙️ ការកំណត់</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="error-message" style="background: <?php echo $messageType === 'success' ? '#e8f5e9' : '#ffebee'; ?>;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Admin Profile Card -->
            <form method="POST" enctype="multipart/form-data" class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar-container">
                        <?php
                        $profilePic = $currentUser['profile_picture'] ?? '';
                        $avatarSrc = $profilePic && file_exists('../uploads/profile/' . $profilePic) 
                            ? '../uploads/profile/' . htmlspecialchars($profilePic) 
                            : '';
                        ?>
                        <?php if ($avatarSrc): ?>
                            <img src="<?php echo $avatarSrc; ?>" alt="Profile Picture" class="profile-avatar-img">
                        <?php else: ?>
                            <div class="profile-avatar">
                                <?php echo strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        <label for="profile_picture_input" class="avatar-edit-btn" title="Click to upload photo">📷</label>
                        <input type="file" id="profile_picture_input" name="profile_picture" accept="image/*" style="display: none;" onchange="this.form.submit()">
                    </div>
                    <div class="profile-info">
                        <h2><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin'); ?></h2>
                        <span class="profile-role">Administrator</span>
                    </div>
                </div>
                <div class="profile-details">
                    <div class="profile-detail">
                        <span class="detail-label">Username</span>
                        <span class="detail-value"><?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?></span>
                    </div>
                    <div class="profile-detail">
                        <span class="detail-label">Role</span>
                        <span class="detail-value">Administrator</span>
                    </div>
                    <div class="profile-detail">
                        <span class="detail-label">Status</span>
                        <span class="detail-value status-active">Active</span>
                    </div>
                </div>
            </form>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>School Settings</h2>
                </div>
                <form method="POST">
                    <input type="hidden" name="update_settings" value="1">
                    <div class="form-group">
                        <label>School Name</label>
                        <input type="text" name="school_name" value="<?php echo htmlspecialchars($settings['school_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Timezone</label>
                        <input type="text" name="timezone" value="<?php echo htmlspecialchars($settings['timezone'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn-add">Update Settings</button>
                </form>
            </div>
            
            <div class="content-card">
                <div class="content-card-header">
                    <h2>Change Password</h2>
                </div>
                <form method="POST">
                    <input type="hidden" name="change_password" value="1">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn-add">Change Password</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
