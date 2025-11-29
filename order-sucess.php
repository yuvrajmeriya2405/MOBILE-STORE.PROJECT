<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = intval($_GET['order_id']);
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
?>

<div class="success-container">
    <h2>🎉 Order Placed Successfully!</h2>
    <p>Thank you for your order.</p>

    <div class="order-details">
        <p><b>Order ID:</b> #<?php echo $order_id; ?></p>
        <p><b>Name:</b> <?php echo htmlspecialchars($order['name']); ?></p>
        <p><b>Phone:</b> <?php echo htmlspecialchars($order['phone']); ?></p>
        <p><b>Amount:</b> ₹<?php echo number_format($order['total_amount'],2); ?></p>
        <p><b>Payment Method:</b> <?php echo htmlspecialchars($order['payment_method']); ?></p>
        <p><b>Status:</b> <?php echo htmlspecialchars($order['order_status']); ?></p>
    </div>

    <a href="index.php" class="btn-back">Continue Shopping</a>
</div>

<style>
.success-container{
    max-width:700px;
    margin:80px auto;
    text-align:center;
    background: rgba(255,255,255,0.95);
    padding:40px;
    border-radius:15px;
    box-shadow:0 12px 35px rgba(0,0,0,0.15);
    font-family: 'Poppins', sans-serif;
}

.success-container h2{
    font-size:28px;
    color:#0d47a1;
    margin-bottom:20px;
}

.success-container p{
    font-size:16px;
    color:#333;
    margin-bottom:15px;
}

.order-details{
    text-align:left;
    background:#f0f2f5;
    padding:20px;
    border-radius:12px;
    margin:20px 0;
}

.order-details p{
    margin:8px 0;
    font-size:15px;
    color:#000;
}

.btn-back{
    display:inline-block;
    background: linear-gradient(135deg,#ff416c,#ff4b2b);
    color:#fff;
    padding:12px 25px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-back:hover{
    transform:scale(1.05);
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
</style>

<?php
include 'footer.php';
?>
