<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

if (!isset($_SESSION['appointment_final'])) {
    header("Location: services.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$data = $_SESSION['appointment_final'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (isset($_POST['confirm'])) {
    $status = 'confirmed';
    
    $sql = "INSERT INTO appointments (user_id, service_id, appointment_date, appointment_time, symptoms, notes, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $insert = $conn->prepare($sql);
    
    $insert->bind_param("iissssss", 
        $user_id, 
        $data['service_id'], 
        $data['date'], 
        $data['time'], 
        $data['symptoms'], 
        $data['notes'], 
        $data['price'],
        $status
    );
    
    if ($insert->execute()) {
        unset($_SESSION['appointment_temp']);
        unset($_SESSION['appointment_final']);
        
        echo "<script>alert('Appointment Booked Successfully!'); window.location.href='customer_dashboard.php';</script>";
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Booking - DentalCare</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; display: flex; justify-content: center; padding: 40px; }
        
        .confirm-card {
            background: white; width: 100%; max-width: 600px; padding: 40px; border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 5px solid #2a9d8f;
        }
        
        h1 { color: #264653; text-align: center; margin-bottom: 30px; }
        h3 { color: #2a9d8f; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 20px; }
        
        .info-group { margin-bottom: 15px; display: flex; justify-content: space-between; }
        .label { color: #666; font-weight: 500; }
        .value { color: #333; font-weight: bold; }
        
        .total-price {
            background: #e0f2f1; padding: 15px; border-radius: 8px; margin-top: 20px;
            display: flex; justify-content: space-between; align-items: center; font-size: 1.2rem;
        }
        .total-price span { color: #264653; font-weight: bold; }
        
        .btn-group { display: flex; gap: 15px; margin-top: 30px; }
        .btn { flex: 1; padding: 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 16px; font-weight: bold; text-align: center; text-decoration: none; }
        .btn-confirm { background: #2a9d8f; color: white; }
        .btn-confirm:hover { background: #21867a; }
        .btn-back { background: #e0e0e0; color: #555; }
        .btn-back:hover { background: #d0d0d0; }
    </style>
</head>
<body>

<div class="confirm-card">
    <h1>Confirm Your Booking</h1>
    
    <?php if(isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

    <h3>👤 Patient Details</h3>
    <div class="info-group">
        <span class="label">Name:</span>
        <span class="value"><?php echo htmlspecialchars($user['name']); ?></span>
    </div>
    <div class="info-group">
        <span class="label">Email:</span>
        <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
    </div>
    <div class="info-group">
        <span class="label">Phone:</span>
        <span class="value"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></span>
    </div>

    <h3>🦷 Appointment Details</h3>
    <div class="info-group">
        <span class="label">Treatment:</span>
        <span class="value"><?php echo htmlspecialchars($data['service_name']); ?></span>
    </div>
    <div class="info-group">
        <span class="label">Date:</span>
        <span class="value"><?php echo date('d M Y', strtotime($data['date'])); ?></span>
    </div>
    <div class="info-group">
        <span class="label">Time:</span>
        <span class="value"><?php echo date('h:i A', strtotime($data['time'])); ?></span>
    </div>
    
    <?php if(!empty($data['symptoms'])): ?>
    <div class="info-group">
        <span class="label">Symptoms:</span>
        <span class="value"><?php echo htmlspecialchars($data['symptoms']); ?></span>
    </div>
    <?php endif; ?>

    <div class="total-price">
        Total Price:
        <span>RM <?php echo number_format($data['price'], 2); ?></span>
    </div>

    <form method="POST">
        <div class="btn-group">
            <a href="appointment_details.php" class="btn btn-back">Back</a>
            <button type="submit" name="confirm" class="btn btn-confirm">Confirm Booking</button>
        </div>
    </form>
</div>

</body>
</html>