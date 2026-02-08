<?php
session_start();
require_once 'db_connect.php';

$msg = "";
$appointment_date = "";
$service_id = isset($_GET['service_id']) ? $_GET['service_id'] : "";
$available_slots = [];
$show_time_slots = false;

if($service_id) {
    $s_query = $conn->query("SELECT service_name FROM services WHERE service_id = $service_id");
    $s_data = $s_query->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["check_availability"])) {
        $appointment_date = $_POST["appointment_date"];
        $service_id = $_POST["service"];
        
        if (empty($appointment_date)) {
            $msg = "<p style='color:red'>Please select a date.</p>";
        } else {
            $stmt = $conn->prepare("SELECT appointment_time FROM appointments WHERE appointment_date = ?");
            $stmt->bind_param("s", $appointment_date);
            $stmt->execute();
            $result = $stmt->get_result();
            $booked = [];
            while ($row = $result->fetch_assoc()) $booked[] = $row['appointment_time'];
            
            $all_slots = ["09:00:00", "10:00:00", "11:00:00", "12:00:00", "14:00:00", "15:00:00", "16:00:00"];
            $available_slots = array_diff($all_slots, $booked);
            $show_time_slots = true;
        }
    }
    
    if (isset($_POST['select_time'])) {
        $_SESSION['appointment_temp'] = [
            'service_id' => $_POST['service_id'],
            'appointment_date' => $_POST['appointment_date'],
            'appointment_time' => $_POST['appointment_time']
        ];
        header("Location: appointment_details.php");
        exit();
    }
}

$services = $conn->query("SELECT * FROM services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Check Availability</title>
    <style>
        body { font-family: sans-serif; background: #ecf4f3; padding: 20px; }
        .box { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        select, input { width: 100%; padding: 10px; margin: 10px 0; }
        .slot-btn { padding: 10px; margin: 5px; background: #28a745; color: white; border: none; cursor: pointer; }
        .btn-check { background: #2d9596; color: white; border: none; width: 100%; padding: 12px; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h2>Book Appointment</h2>
    <?php echo $msg; ?>
    <form method="POST">
        <label>Service:</label>
        <select name="service">
            <?php while($row = $services->fetch_assoc()): ?>
                <option value="<?php echo $row['service_id']; ?>" <?php if($service_id == $row['service_id']) echo 'selected'; ?>>
                    <?php echo $row['service_name']; ?> (RM <?php echo $row['price']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
        
        <label>Date:</label>
        <input type="date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo $appointment_date; ?>" required>
        
        <button type="submit" name="check_availability" class="btn-check">Check Availability</button>
    </form>

    <?php if($show_time_slots): ?>
        <hr>
        <h3>Available Slots for <?php echo $appointment_date; ?>:</h3>
        <?php if(empty($available_slots)): ?>
            <p>Full for this date.</p>
        <?php else: ?>
            <?php foreach($available_slots as $slot): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                    <input type="hidden" name="appointment_date" value="<?php echo $appointment_date; ?>">
                    <input type="hidden" name="appointment_time" value="<?php echo $slot; ?>">
                    <button type="submit" name="select_time" class="slot-btn"><?php echo substr($slot, 0, 5); ?></button>
                </form>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>