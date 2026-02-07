<?php
/**
 * Fix Database - Add missing columns
 */

require_once 'config/database.php';

$message = '';
$messageType = '';

try {
    // Add father_name column to students
    try {
        $pdo->exec("ALTER TABLE students ADD COLUMN father_name VARCHAR(100) AFTER parent_id");
        $message .= "✓ Added father_name column to students<br>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            $message .= "✓ father_name column already exists<br>";
        } else {
            $message .= "⚠ father_name: " . $e->getMessage() . "<br>";
        }
    }
    
    // Add mother_name column to students
    try {
        $pdo->exec("ALTER TABLE students ADD COLUMN mother_name VARCHAR(100) AFTER father_name");
        $message .= "✓ Added mother_name column to students<br>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            $message .= "✓ mother_name column already exists<br>";
        } else {
            $message .= "⚠ mother_name: " . $e->getMessage() . "<br>";
        }
    }
    
    // Add profile_picture column to users
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) AFTER password");
        $message .= "✓ Added profile_picture column to users<br>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            $message .= "✓ profile_picture column already exists<br>";
        } else {
            $message .= "⚠ profile_picture: " . $e->getMessage() . "<br>";
        }
    }
    
    // Create uploads directory
    $uploadDir = 'uploads/profile/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
        $message .= "✓ Created uploads directory<br>";
    }
    
    $messageType = 'success';
} catch (PDOException $e) {
    $message = 'Error: ' . $e->getMessage();
    $messageType = 'error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Database</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .fix-container {
            max-width: 500px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(255, 154, 158, 0.2);
            text-align: center;
        }
        .fix-container h1 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        .fix-container p {
            margin-bottom: 20px;
        }
        .success {
            background: #e8f5e9;
            color: #4caf50;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .error {
            background: #ffebee;
            color: #f44336;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="fix-container">
        <h1>🔧 Fix Database</h1>
        <?php if ($message): ?>
            <div class="<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    </div>
</body>
</html>
