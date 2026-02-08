<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

$user_role = $_SESSION['user_role'] ?? 'customer';
$user_name = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DentalCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --teal: #2a9d8f;
            --teal-dark: #21867a;
            --teal-light: #e0f2f1;
            --dark-blue: #264653;
            --bg-gradient: linear-gradient(135deg, #f8f9fa 0%, #e0f2f1 100%);
        }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; background: var(--bg-gradient); min-height: 100vh; }
        
        .header { 
            background: linear-gradient(to right, var(--dark-blue), var(--teal)); 
            color: white; padding: 15px 30px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex; justify-content: space-between; align-items: center;
            position: fixed; width: 100%; top: 0; z-index: 100;
        }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-name span { color: var(--teal-light); font-size: 14px; }
        .logout-btn { 
            background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.3); 
            padding: 8px 15px; border-radius: 20px; cursor: pointer; font-size: 13px; transition: 0.3s;
            display: flex; align-items: center; gap: 5px;
        }
        .logout-btn:hover { background: white; color: var(--teal); }
        
        .sidebar { 
            width: 260px; background: white; height: 100vh; position: fixed; top: 0; left: 0; 
            padding-top: 70px; box-shadow: 2px 0 15px rgba(0,0,0,0.05); z-index: 90;
        }
        .menu-item { 
            padding: 15px 25px; display: flex; align-items: center; gap: 15px;
            color: #666; text-decoration: none; font-weight: 600; transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .menu-item:hover { background: var(--teal-light); color: var(--teal); }
        .menu-item.active { background: var(--teal-light); color: var(--teal); border-left-color: var(--teal); }
        .menu-item i { width: 25px; text-align: center; font-size: 1.1rem; }
        
        .content { margin-left: 260px; padding: 100px 40px 40px; }
        
        .welcome-card {
            background: white; padding: 40px; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-bottom: 40px;
            position: relative; overflow: hidden; /* 用于隐藏溢出的装饰图标 */
            border-top: 5px solid var(--teal);
        }
        .welcome-card h2 { color: var(--dark-blue); margin-top: 0; font-size: 2rem; }
        .welcome-card p { color: #666; font-size: 1.1rem; max-width: 600px; }
        .decoration-icon {
            position: absolute; top: -30px; right: -30px;
            font-size: 15rem; color: var(--teal); opacity: 0.05;
            transform: rotate(-15deg); pointer-events: none;
        }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .stat-card {
            background: white; padding: 25px; border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px;
            transition: transform 0.3s; border: 1px solid #eee;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-color: var(--teal-light); }
        .stat-icon {
            width: 60px; height: 60px; background: var(--teal-light); color: var(--teal);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; flex-shrink: 0;
        }
        .stat-info label { display: block; color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .stat-info span { font-size: 20px; font-weight: 700; color: var(--dark-blue); }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .content { margin-left: 0; padding: 90px 20px 20px; }
            .header h1 span { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-tooth"></i> <span>DentalCare</span></h1>
        <div class="user-info">
            <div class="user-name">Hello, <?php echo htmlspecialchars($user_name); ?><br><span><?php echo ucfirst($user_role); ?></span></div>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="sidebar">
        <a href="index.php" class="menu-item"><i class="fas fa-home"></i> Back to Homepage</a>
        <div class="menu-divider" style="height:1px; background:#eee; margin: 15px 25px;"></div>
        
        <?php if ($user_role == 'customer'): ?>
            <a href="customer_dashboard.php" class="menu-item active"><i class="fas fa-columns"></i> Dashboard</a>
            <a href="my_appointments.php" class="menu-item"><i class="fas fa-calendar-check"></i> My Appointments</a>
            <a href="treatment_records.php" class="menu-item"><i class="fas fa-file-medical"></i> Treatment Records</a>
        <?php endif; ?>

        <div class="menu-divider" style="height:1px; background:#eee; margin: 15px 25px;"></div>
        <a href="profile.php" class="menu-item"><i class="fas fa-user-cog"></i> Personal Info</a>
        <a href="change_password.php" class="menu-item"><i class="fas fa-lock"></i> Change Password</a>
    </div>
    
    <div class="content">
        <div class="welcome-card">
            <i class="fas fa-smile-beam decoration-icon"></i>
            <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h2>
            <p>This is your personal dashboard. You can manage your appointments, view your medical history, and update your profile details here.</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-user-tag"></i></div>
                <div class="stat-info">
                    <label>Account Role</label>
                    <span><?php echo ucfirst($user_role); ?></span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="far fa-id-card"></i></div>
                <div class="stat-info">
                    <label>Member ID</label>
                    <span>#<?php echo str_pad($_SESSION['user_id'], 6, '0', STR_PAD_LEFT); ?></span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="far fa-calendar-alt"></i></div>
                <div class="stat-info">
                    <label>Today's Date</label>
                    <span><?php echo date('d M Y'); ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>