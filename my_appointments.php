<?php
session_start();
require_once 'db_connect.php';

// 1. 检查用户登录
if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// 2. 处理取消预约
if (isset($_POST['cancel_id'])) {
    $cancel_id = intval($_POST['cancel_id']);
    
    $update_sql = "UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ? AND user_id = ? AND status != 'completed'";
    
    if ($stmt = $conn->prepare($update_sql)) {
        $stmt->bind_param("ii", $cancel_id, $user_id);
        if ($stmt->execute()) {
            $msg = "<div class='alert success'>Appointment #$cancel_id has been cancelled successfully.</div>";
        } else {
            $msg = "<div class='alert error'>Failed to cancel appointment (Database Error).</div>";
        }
        $stmt->close();
    } else {
        // 如果 prepare 失败，记录错误但不要崩溃页面
        error_log("Prepare failed in cancel: " . $conn->error);
        $msg = "<div class='alert error'>System error: Could not process cancellation.</div>";
    }
}

// 3. 查询预约列表 (加入了错误检查)
$sql = "SELECT a.*, s.service_name, s.price, s.duration 
        FROM appointments a 
        JOIN services s ON a.service_id = s.service_id 
        WHERE a.user_id = ? 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = null;

// 安全的 prepare 检查
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // 如果这里报错，说明 SQL 还是有问题（比如表名不对）
    // 为了方便你调试，我保留了具体的错误显示，上线后可以去掉
    die("Error loading appointments: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - DentalCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #2d9596; --dark: #265073; --light: #ecf4f3; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; display: flex; min-height: 100vh; }
        
        .sidebar { width: 250px; background: white; box-shadow: 2px 0 5px rgba(0,0,0,0.05); padding-top: 20px; position: fixed; height: 100%; }
        .menu-item { padding: 15px 25px; color: #333; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .menu-item:hover { background: #e8f4ff; color: var(--primary); }
        .menu-item.active { background: var(--primary); color: white; }
        
        .main-content { flex: 1; margin-left: 250px; padding: 40px; }
        .container { max-width: 1000px; margin: 0 auto; }
        
        h1 { color: var(--dark); margin-bottom: 30px; font-size: 2rem; }
        
        .appt-card { background: white; border-radius: 15px; padding: 25px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--primary); transition: transform 0.2s; }
        .appt-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        
        .appt-info h3 { margin: 0 0 10px 0; color: var(--dark); font-size: 1.2rem; }
        .appt-meta { color: #666; font-size: 0.95rem; margin-bottom: 5px; display: flex; gap: 20px; }
        .appt-meta i { color: var(--primary); width: 20px; }
        
        .status-badge { padding: 6px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-completed { background: #cce5ff; color: #004085; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .btn-cancel { background: #ff6b6b; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; transition: 0.3s; font-weight: 600; }
        .btn-cancel:hover { background: #fa5252; }
        
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        
        .empty-state { text-align: center; padding: 50px; background: white; border-radius: 15px; color: #888; }
        .empty-state i { font-size: 4rem; margin-bottom: 20px; color: #ddd; }
        .btn-book { display: inline-block; background: var(--primary); color: white; padding: 10px 25px; border-radius: 25px; text-decoration: none; margin-top: 15px; font-weight: bold; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
            .appt-card { flex-direction: column; align-items: flex-start; gap: 15px; }
            .appt-actions { width: 100%; display: flex; justify-content: space-between; align-items: center; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="menu-item" onclick="location.href='index.php'"><i class="fas fa-home"></i> Home</div>
        <div class="menu-item" onclick="location.href='customer_dashboard.php'"><i class="fas fa-columns"></i> Dashboard</div>
        <div class="menu-item active"><i class="fas fa-calendar-check"></i> My Appointments</div>
        <div class="menu-item" onclick="location.href='treatment_records.php'"><i class="fas fa-file-medical"></i> Records</div>
        <div class="menu-item" onclick="location.href='profile.php'"><i class="fas fa-user"></i> Profile</div>
        <div class="menu-item" onclick="location.href='logout.php'"><i class="fas fa-sign-out-alt"></i> Logout</div>
    </div>

    <div class="main-content">
        <div class="container">
            <h1>My Appointments</h1>
            
            <?php echo $msg; ?>

            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): 
                    $date = date('d M Y', strtotime($row['appointment_date']));
                    $time = date('h:i A', strtotime($row['appointment_time']));
                    $status = strtolower($row['status']);
                    // 防止数据缺失报错
                    $dentist = isset($row['dentist_preference']) ? $row['dentist_preference'] : 'Any Available Dentist';
                    $price = isset($row['total_price']) ? $row['total_price'] : 0;
                ?>
                    <div class="appt-card" style="border-left-color: <?php echo ($status=='cancelled')?'#ff6b6b':(($status=='confirmed')?'#2d9596':'#f1c40f'); ?>;">
                        <div class="appt-info">
                            <h3><?php echo htmlspecialchars($row['service_name']); ?></h3>
                            <div class="appt-meta">
                                <span><i class="far fa-calendar-alt"></i> <?php echo $date; ?></span>
                                <span><i class="far fa-clock"></i> <?php echo $time; ?></span>
                            </div>
                            <div class="appt-meta">
                                <span><i class="fas fa-user-md"></i> <?php echo htmlspecialchars($dentist); ?></span>
                                <span><i class="fas fa-tag"></i> RM <?php echo number_format($price, 2); ?></span>
                            </div>
                        </div>
                        
                        <div class="appt-actions">
                            <span class="status-badge status-<?php echo $status; ?>">
                                <?php echo ucfirst($status); ?>
                            </span>
                            
                            <?php if ($status != 'cancelled' && $status != 'completed'): ?>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');" style="display:inline; margin-left: 15px;">
                                    <input type="hidden" name="cancel_id" value="<?php echo $row['appointment_id']; ?>">
                                    <button type="submit" class="btn-cancel"><i class="fas fa-times"></i> Cancel</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="far fa-calendar-times"></i>
                    <h3>No appointments found</h3>
                    <p>You haven't booked any dental appointments yet.</p>
                    <a href="services.php" class="btn-book">Book Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
<?php
// 关闭连接
if (isset($stmt) && $stmt) $stmt->close();
$conn->close();
?>