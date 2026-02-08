<?php
session_start();
require_once 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: customer_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $phone, $user_id); 
    if ($stmt->execute()) {
        $msg = "<p style='color:green;'>Profile updated successfully!</p>";
        $_SESSION['user_name'] = $name; 
    } else {
        $msg = "<p style='color:red;'>Error updating profile.</p>";
    }
}


$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Personal Information</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; display: flex; }
        .sidebar { width: 250px; background: white; height: 100vh; padding-top: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .menu-item { padding: 15px 20px; cursor: pointer; color: #333; border-bottom: 1px solid #eee; }
        .menu-item:hover { background: #e8f4ff; color: #2d9596; }
        .content { flex: 1; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 10px; max-width: 600px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #2d9596; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="menu-item" onclick="location.href='customer_dashboard.php'">⬅ Back to Dashboard</div>
</div>

<div class="content">
    <div class="card">
        <h2>Personal Information</h2>
        <?php echo $msg; ?>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            
            <label>Email (Cannot be changed)</label>
            <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background:#eee;">
            
            <button type="submit" class="btn">Save Changes</button>
        </form>
    </div>
</div>

</body>
</html>