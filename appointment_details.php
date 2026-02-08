<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; 
    header("Location: customer_login.php"); 
    exit();
}

if (!isset($_SESSION['appointment_temp'])) {
    header("Location: check_availability.php");
    exit();
}

$temp = $_SESSION['appointment_temp'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM services WHERE service_id = ?");
$stmt->bind_param("i", $temp['service_id']);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

$u_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?"); 
$u_stmt->bind_param("i", $user_id);
$u_stmt->execute();
$user = $u_stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['appointment_final'] = [
        'user_id' => $user_id,
        'service_id' => $service['service_id'],
        'service_name' => $service['service_name'],
        'price' => $service['price'],
        'date' => $temp['appointment_date'],
        'time' => $temp['appointment_time'],
        'symptoms' => $_POST['symptoms'] ?? '',
        'notes' => $_POST['notes'] ?? ''
    ];
    header("Location: checkout_confirmation.php"); 
}
?>
<!DOCTYPE html>
<html>
<head><title>Confirm Details</title><style>body{font-family:sans-serif;padding:20px;}</style></head>
<body>
    <h2>Confirm Your Details</h2>
    <p><strong>Service:</strong> <?php echo $service['service_name']; ?></p>
    <p><strong>Date:</strong> <?php echo $temp['appointment_date']; ?> at <?php echo $temp['appointment_time']; ?></p>
    <p><strong>Price:</strong> RM <?php echo $service['price']; ?></p>
    
    <form method="POST">
        <label>Symptoms/Notes:</label><br>
        <textarea name="symptoms" style="width:100%; height:100px;"></textarea><br><br>
        <button type="submit" style="padding:10px 20px; background:#2d9596; color:white; border:none;">Proceed to Checkout</button>
    </form>
</body>
</html>