<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);

// Get product price
$product = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
$price = mysqli_fetch_assoc($product)['price'];

// Check if product already in cart
$check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id");
if(mysqli_num_rows($check) > 0){
    mysqli_query($conn, "UPDATE cart SET quantity=quantity+$quantity WHERE user_id=$user_id AND product_id=$product_id");
} else {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, price) VALUES ($user_id, $product_id, $quantity, $price)");
}

header("Location: cart.php");
exit;
?>
