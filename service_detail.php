<?php
session_start();
require_once 'db_connect.php'; 

$service_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$selected_service = null;

if($service_id > 0) {
    $sql = "SELECT * FROM services WHERE service_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $service_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if($result && mysqli_num_rows($result) > 0) {
        $selected_service = mysqli_fetch_assoc($result);
    }
}

$all_services = [];
$sql_all = "SELECT service_id, service_name FROM services ORDER BY service_id";
$result_all = mysqli_query($conn, $sql_all);
if($result_all) {
    while($row = mysqli_fetch_assoc($result_all)) {
        $all_services[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $selected_service ? htmlspecialchars($selected_service['service_name']) : 'Service Details'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn { padding: 10px 20px; background: #2d9596; color: white; text-decoration: none; border-radius: 5px; }
        .back-btn { background: #666; }
    </style>
</head>
<body>
    <div class="container">
        <?php if($selected_service): ?>
            <h1><?php echo htmlspecialchars($selected_service['service_name']); ?></h1>
            <p style="font-size: 1.5rem; color: #2d9596; font-weight: bold;">
                RM <?php echo number_format($selected_service['price'], 2); ?>
            </p>
            <p><i class="far fa-clock"></i> Duration: <?php echo $selected_service['duration']; ?> mins</p>
            <hr>
            <p><?php echo nl2br(htmlspecialchars($selected_service['description'])); ?></p>
            <br>
            <a href="check_availability.php?service_id=<?php echo $service_id; ?>" class="btn">Book Now</a>
            <a href="services.php" class="btn back-btn">Back to Services</a>
        <?php else: ?>
            <h1>Service Not Found</h1>
            <a href="services.php" class="btn back-btn">Back to Services</a>
        <?php endif; ?>
    </div>
</body>
</html>