<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $quantity = intval($_POST['quantity']);
    $total = floatval($_POST['total']);
    $method = $_POST['payment_method'];

    $sql = "INSERT INTO orders (user_id, product_id, name, email, phone, address, quantity, total_amount, payment_method)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissssiis", $user_id, $product_id, $name, $email, $phone, $address, $quantity, $total, $method);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        if ($method == 'COD') {
            header("Location: order-sucess.php?order_id=$order_id");
        } else {
            header("Location: online-payment.php?order_id=$order_id");
        }
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
