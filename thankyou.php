<?php
include 'db.php';
include 'header.php'; // ✅ Header include

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = intval($_GET['order_id']);
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
?>

<section class="thankyou-section">
    <div class="thankyou-box">
        <h2>🎉 Thank You for Your Order!</h2>
        <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
        <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
        <p><strong>Total Amount:</strong> ₹<?php echo $order['total_amount']; ?></p>
        <p>We’ll deliver your order soon to:</p>
        <p><?php echo nl2br(htmlspecialchars($order['address'])); ?></p>

        <a href="index.php" class="btn-home">🏠 Continue Shopping</a>
    </div>
</section>

<style>
.thankyou-section {
    max-width: 800px;
    margin: 80px auto;
    font-family: 'Poppins', sans-serif;
}
.thankyou-box {
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    text-align: center;
}
.thankyou-box h2 {
    color: #28a745;
    font-size: 32px;
    margin-bottom: 15px;
}
.thankyou-box p {
    color: #555;
    font-size: 16px;
    margin: 8px 0;
}
.btn-home {
    display: inline-block;
    margin-top: 25px;
    background: #007bff;
    color: white;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}
.btn-home:hover {
    background: #0056b3;
}
</style>

<?php include 'footer.php'; // ✅ Footer include ?>
