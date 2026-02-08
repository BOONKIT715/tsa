<?php
// process_checkout.php
session_start();
require_once 'database.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php?error=empty_cart');
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
$address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
$city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_STRING);
$postcode = filter_input(INPUT_POST, 'postcode', FILTER_SANITIZE_STRING);
$payment_method = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);
$card_number = filter_input(INPUT_POST, 'card_number', FILTER_SANITIZE_STRING);

$errors = [];

if (empty($full_name)) $errors[] = "Full name is required";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
if (empty($phone)) $errors[] = "Phone number is required";
if (empty($address)) $errors[] = "Address is required";
if (empty($payment_method)) $errors[] = "Payment method is required";

if (!empty($errors)) {
    $_SESSION['checkout_errors'] = $errors;
    header('Location: checkout.php');
    exit();
}

try {
    $pdo->beginTransaction();
    
    $order_total = calculateCartTotal($_SESSION['cart']);
    $order_number = 'ORD' . strtoupper(uniqid());
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_number, full_name, email, phone, address, city, postcode, payment_method, total_amount, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'processing')");
    $stmt->execute([$user_id, $order_number, $full_name, $email, $phone, $address, $city, $postcode, $payment_method, $order_total]);
    
    $order_id = $pdo->lastInsertId();
    
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, subtotal) 
                          VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $stmt->execute([$order_id, $item['id'], $item['name'], $item['quantity'], $item['price'], $subtotal]);
    }
    
    unset($_SESSION['cart']);
    
    $_SESSION['order_id'] = $order_number;
    $_SESSION['order_details'] = [
        'order_id' => $order_id,
        'order_number' => $order_number,
        'full_name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'city' => $city,
        'postcode' => $postcode,
        'payment_method' => $payment_method,
        'total_amount' => $order_total,
        'order_date' => date('Y-m-d H:i:s')
    ];
    
    $pdo->commit();
    
    header("Location: checkout_confirmation.php?order_id=" . $order_number);
    exit();
    
} catch (Exception $e) {
    $pdo->rollBack();
    
    error_log("Checkout error: " . $e->getMessage());
    
    header('Location: checkout.php?error=processing_error');
    exit();
}

function calculateCartTotal($cart) {
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}
?>