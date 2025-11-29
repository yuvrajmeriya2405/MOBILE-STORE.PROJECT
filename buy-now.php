<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// **Check if POST data exists**
if(!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    die("Invalid request!");
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']); // sanitize
$quantity = intval($_POST['quantity']);

if($quantity < 1){
    $quantity = 1;
}

// Clear old cart and add only this product
$stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, price) 
                        SELECT ?, id, ?, price FROM products WHERE id=?");
$stmt->bind_param("iii", $user_id, $quantity, $product_id);
$stmt->execute();

// Redirect to checkout page
header("Location: checkout.php");
exit;
?>
