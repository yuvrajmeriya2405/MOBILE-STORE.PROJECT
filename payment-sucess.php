<?php
include 'db.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = intval($_GET['order_id']);
$conn->query("UPDATE orders SET payment_status='Paid', order_status='Processing' WHERE id=$order_id");

header("Location: order-success.php?order_id=$order_id");
exit;
?>
