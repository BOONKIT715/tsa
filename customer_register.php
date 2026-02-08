<?php
session_start();
require_once 'db_connect.php'; // 使用统一数据库连接

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
 
    $role = 'customer'; 
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows > 0) {
            $error = "Email already registered";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
            
            if ($insert_stmt->execute()) {
                $success = "Registration successful! Redirecting to login...";
                
                echo '<meta http-equiv="refresh" content="2;url=customer_login.php">';
            } else {
                $error = "Registration failed: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - DentalCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body {
            background: linear-gradient(135deg, #e0f2f1 0%, #b2dfdb 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .register-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 450px;
            border-top: 5px solid #2a9d8f; /* Teal */
        }
        
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 40px; color: #2a9d8f; margin-bottom: 10px; }
        .header h2 { color: #264653; margin-bottom: 5px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #264653; font-weight: 600; font-size: 14px; }
        
        .form-group input { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; transition: 0.3s;
            background-color: #fcfcfc;
        }
        .form-group input:focus { 
            border-color: #2a9d8f; outline: none; box-shadow: 0 0 0 3px rgba(42, 157, 143, 0.1); 
        }
        
        .btn {
            width: 100%; padding: 14px; background: #2a9d8f; color: white; border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn:hover { background: #21867a; transform: translateY(-2px); }
        
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #c62828; display: flex; align-items: center; gap: 10px; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #2e7d32; display: flex; align-items: center; gap: 10px; }
        
        .links { text-align: center; margin-top: 25px; font-size: 14px; border-top: 1px solid #eee; padding-top: 20px; }
        .links a { color: #2a9d8f; text-decoration: none; font-weight: 600; }
        .links a:hover { text-decoration: underline; }
        .back-link { display: inline-block; margin-top: 10px; color: #666; transition: 0.3s; }
        .back-link:hover { color: #2a9d8f; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="header">
            <div class="logo"><i class="fas fa-tooth"></i></div>
            <h2>Create Account</h2>
            <p style="color:#666">Join DentalCare Clinic today</p>
        </div>
        
        <?php if($error): ?><div class="error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>
        <?php if($success): ?><div class="success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="example@email.com">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6" placeholder="At least 6 characters">
            </div>
            
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required placeholder="Re-enter password">
            </div>
            
            <button type="submit" class="btn">Create Account</button>
        </form>
        
        <div class="links">
            Already have an account? <a href="customer_login.php">Sign In</a>
            <br>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</body>
</html>