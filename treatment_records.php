<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT a.*, s.service_name 
        FROM appointments a 
        JOIN services s ON a.service_id = s.service_id 
        WHERE a.user_id = ? AND a.status = 'completed' 
        ORDER BY a.appointment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Treatment Records</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; display: flex; }
        .sidebar { width: 250px; background: white; height: 100vh; padding-top: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .menu-item { padding: 15px 20px; cursor: pointer; color: #333; border-bottom: 1px solid #eee; }
        .content { flex: 1; padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #2d9596; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="menu-item" onclick="location.href='customer_dashboard.php'">⬅ Back to Dashboard</div>
</div>

<div class="content">
    <h2>My Treatment History</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Treatment</th>
                    <th>Dentist Notes</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($row['appointment_date'])); ?></td>
                        <td><?php echo date('h:i A', strtotime($row['appointment_time'])); ?></td>
                        <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['notes'] ?? 'No notes'); ?></td>
                        <td>RM <?php echo number_format($row['total_price'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="background:white; padding:20px; border-radius:10px;">You have no completed treatments yet.</p>
    <?php endif; ?>
</div>

</body>
</html>