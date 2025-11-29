<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$cart_id = intval($_POST['cart_id']);
$quantity = intval($_POST['quantity']);

$stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE id=? AND user_id=?");
$stmt->bind_param("iii", $quantity, $cart_id, $_SESSION['user_id']);
$stmt->execute();

header("Location: cart.php");
exit;
?>
