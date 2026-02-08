<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $user_id = $_SESSION['user_id'];

    // 修正：使用 id 字段
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if (password_verify($current_pass, $res['password'])) {
        if ($new_pass === $confirm_pass) {
            if (strlen($new_pass) < 6) {
                 $msg = "<div class='alert error'><i class='fas fa-times-circle'></i> New password must be at least 6 characters.</div>";
            } else {
                $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                // 修正：使用 id 字段
                $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update->bind_param("si", $new_hashed, $user_id);
                if ($update->execute()) {
                    $msg = "<div class='alert success'><i class='fas fa-check-circle'></i> Password changed successfully!</div>";
                }
            }
        } else {
            $msg = "<div class='alert error'><i class='fas fa-times-circle'></i> New passwords do not match.</div>";
        }
    } else {
        $msg = "<div class='alert error'><i class='fas fa-times-circle'></i> Current password is incorrect.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Change Password - DentalCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* 复用 Profile 页面的样式，保持一致性 */
        :root { --teal: #2a9d8f; --teal-dark: #21867a; --teal-light: #e0f2f1; --dark-blue: #264653; --bg-gradient: linear-gradient(135deg, #f8f9fa 0%, #e0f2f1 100%); }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-gradient); display: flex; min-height: 100vh; }
        
        .sidebar { width: 260px; background: white; padding-top: 30px; box-shadow: 2px 0 15px rgba(0,0,0,0.05); }
        .menu-item { padding: 15px 25px; display: flex; align-items: center; gap: 15px; color: #666; text-decoration: none; font-weight: 600; transition: 0.3s; border-left: 4px solid transparent; }
        .menu-item:hover { background: var(--teal-light); color: var(--teal); }
        .menu-item.active { background: var(--teal-light); color: var(--teal); border-left-color: var(--teal); }
        .menu-item i { width: 25px; text-align: center; font-size: 1.1rem; }

        .content { flex: 1; padding: 50px; display: flex; justify-content: center; align-items: flex-start; }
        
        .card { 
            background: white; padding: 40px; border-radius: 20px; width: 100%; max-width: 550px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.08); border-top: 5px solid var(--teal);
            position: relative; overflow: hidden;
        }
        /* 这里换成了锁的图标装饰 */
        .decoration-icon { position: absolute; top: -20px; right: -20px; font-size: 12rem; color: var(--teal); opacity: 0.04; transform: rotate(15deg); pointer-events: none; }

        h2 { color: var(--dark-blue); margin-bottom: 30px; display: flex; align-items: center; gap: 15px; font-size: 1.8rem; }
        
        .form-group { margin-bottom: 25px; }
        label { display: block; margin-bottom: 10px; color: var(--dark-blue); font-weight: 600; }
        input { 
            width: 100%; padding: 12px 15px; border: 2px solid #eee; border-radius: 10px; font-size: 16px; transition: 0.3s; background: #fcfcfc;
        }
        input:focus { border-color: var(--teal); outline: none; box-shadow: 0 0 0 4px var(--teal-light); background: white; }
        
        /* 密码页面的按钮用红色系表示敏感操作，但为了统一，这里还是用 Teal 渐变，或者你可以换成深色 */
        .btn { 
            width: 100%; padding: 15px; background: linear-gradient(to right, var(--dark-blue), var(--teal-dark)); 
            color: white; border: none; border-radius: 10px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; 
        }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(38, 70, 83, 0.3); }
        
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        @media (max-width: 768px) { .sidebar { display: none; } .content { padding: 30px 20px; } }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="customer_dashboard.php" class="menu-item"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <div class="menu-divider" style="height:1px; background:#eee; margin: 15px 25px;"></div>
    <a href="profile.php" class="menu-item"><i class="fas fa-user-cog"></i> Personal Info</a>
    <a href="change_password.php" class="menu-item active"><i class="fas fa-lock"></i> Change Password</a>
</div>

<div class="content">
    <div class="card">
        <i class="fas fa-shield-alt decoration-icon"></i>
        <h2><i class="fas fa-key" style="color: var(--teal);"></i> Change Password</h2>
        <?php echo $msg; ?>
        <form method="POST">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
            </div>
            
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" required minlength="6" placeholder="At least 6 characters">
            </div>
            
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn">Update Password</button>
        </form>
    </div>
</div>

</body>
</html>