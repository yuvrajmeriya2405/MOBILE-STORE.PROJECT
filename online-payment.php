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

<div class="payment-box">
    <h2>💳 Online Payment</h2>
    <p><b>Order ID:</b> #<?php echo $order_id; ?></p>
    <p><b>Amount:</b> ₹<?php echo number_format($order['total_amount'],2); ?></p>

    <div class="qr-section">
        <p>📱 Scan QR to pay</p>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=merchant@upi&pn=MobileStore&am=<?php echo $order['total_amount']; ?>&tn=Order%20<?php echo $order_id; ?>" alt="QR">
    </div>

    <a href="order-sucess.php?order_id=<?php echo $order_id; ?>" class="btn-success">✅ Payment Done</a>
</div>

<style>
.payment-box{
    max-width:650px;
    margin:80px auto;
    text-align:center;
    background: rgba(255,255,255,0.95);
    padding:40px;
    border-radius:15px;
    box-shadow:0 12px 35px rgba(0,0,0,0.15);
    font-family: 'Poppins', sans-serif;
}

.payment-box h2{
    font-size:28px;
    color:#0d47a1;
    margin-bottom:20px;
}

.payment-box p{
    font-size:16px;
    color:#333;
    margin-bottom:15px;
}

.qr-section{
    margin:25px 0;
}

.qr-section img{
    width:200px;
    border-radius:10px;
    border:4px solid #007bff;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.btn-success{
    display:inline-block;
    margin-top:25px;
    padding:12px 25px;
    background: linear-gradient(135deg,#28a745,#20c997);
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-success:hover{
    transform:scale(1.05);
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
</style>

<?php
include 'footer.php';
?>
