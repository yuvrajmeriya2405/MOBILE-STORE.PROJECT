<?php
session_start();
include 'db.php';
include 'header.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart items (if user came from Buy Now, cart may have 1 product)
$cart_q = $conn->query("SELECT c.id AS cart_id, c.quantity, c.price, p.id AS product_id, p.product_name, p.product_image 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id
                        WHERE c.user_id = $user_id");

if($cart_q->num_rows == 0){
    echo "<h3 style='text-align:center;'>Cart is empty!</h3>";
    include 'footer.php';
    exit;
}

// For simplicity, handle first product (or you can loop through all cart items)
$cart_item = $cart_q->fetch_assoc();

$quantity = intval($cart_item['quantity']);
$price = floatval($cart_item['price']);
$total = $price * $quantity;

$user_q = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_q->fetch_assoc();
?>

<section class="checkout-section">
    <div class="checkout-card">
        <h2>Checkout</h2>

        <form method="POST" action="place-order.php" class="checkout-form">
            <input type="hidden" name="product_id" value="<?php echo $cart_item['product_id']; ?>">
            <input type="hidden" name="price" value="<?php echo $price; ?>">
            <input type="hidden" name="total" id="total-input" value="<?php echo $total; ?>">

            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo $user['mobile']; ?>" required>

            <label>Address:</label>
            <textarea name="address" required><?php echo $user['address']; ?></textarea>

            <div class="product-summary">
                <img src="admin/uploads/<?php echo $cart_item['product_image']; ?>" alt="Product">
                <div>
                    <h3><?php echo $cart_item['product_name']; ?></h3>
                    <p>Price: ₹<span id="price"><?php echo $price; ?></span></p>
                    <label>Qty:</label>
                    <input type="number" name="quantity" id="quantity" value="<?php echo $quantity; ?>" min="1" style="width:60px;">
                    <p>Subtotal: ₹<span id="subtotal"><?php echo $total; ?></span></p>
                </div>
            </div>

            <h3>Payment Method</h3>
            <div class="payment-buttons">
                <button type="submit" name="payment_method" value="COD" class="btn-cod">Cash on Delivery</button>
                <button type="submit" name="payment_method" value="Online" class="btn-online">Online Payment</button>
            </div>
        </form>
    </div>
</section>

<script>
// Auto update subtotal when quantity changes
let qtyInput = document.getElementById('quantity');
let price = parseFloat(document.getElementById('price').innerText);
let subtotalSpan = document.getElementById('subtotal');
let totalInput = document.getElementById('total-input');

qtyInput.addEventListener('input', function(){
    let qty = parseInt(qtyInput.value);
    if(qty < 1) qty = 1;
    let subtotal = qty * price;
    subtotalSpan.innerText = subtotal.toFixed(2);
    totalInput.value = subtotal.toFixed(2);
});
</script>

<style>
.checkout-section { max-width:900px; margin:50px auto; font-family:'Poppins',sans-serif; }
.checkout-card { background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.1); }
.checkout-form label { font-weight:600; display:block; margin-top:10px; }
.checkout-form input,textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; }
.product-summary { display:flex; gap:15px; align-items:center; margin:20px 0; }
.product-summary img { width:100px; border-radius:10px; }
.payment-buttons { display:flex; gap:15px; justify-content:center; margin-top:20px; }
.btn-cod,.btn-online { padding:12px 20px; border:none; border-radius:8px; color:#fff; font-weight:600; cursor:pointer; }
.btn-cod { background:#28a745; } 
.btn-online { background:#007bff; }
</style>

<?php include 'footer.php'; ?>
