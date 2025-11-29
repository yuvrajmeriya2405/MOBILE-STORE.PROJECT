<?php
session_start();
include 'db.php';
include 'header.php'; // Header include

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$sql = "SELECT c.id AS cart_id, c.quantity, c.price, p.id AS product_id, p.product_name, p.product_image 
        FROM cart c 
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<div class="cart-container">
    <h1>Your Cart</h1>

    <?php if ($result->num_rows > 0): ?>
        <div class="cart-cards">
            <?php while($row = $result->fetch_assoc()): 
                $price = floatval($row['price']);
                $quantity = intval($row['quantity']);
                $subtotal = $price * $quantity;
                $total += $subtotal;
            ?>
            <div class="cart-card">
                <img src="admin/uploads/<?php echo htmlspecialchars($row['product_image']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
                <p>Price: ₹<?php echo number_format($price,2); ?></p>
                <p>Subtotal: ₹<?php echo number_format($subtotal,2); ?></p>

                <!-- Update quantity -->
                <form method="POST" action="update-cart.php" class="cart-form">
                    <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                    <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="1">
                    <button type="submit" class="update-btn">Update</button>
                </form>

                <!-- Remove product -->
                <form method="POST" action="remove-cart.php" class="cart-form">
                    <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                    <button type="submit" class="remove-btn">Remove</button>
                </form>

                <!-- Buy Now -->
                <form method="POST" action="checkout.php" class="cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                    <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
                    <button type="submit" class="buy-now-btn">Buy Now</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="cart-total">
            <h2>Total: ₹<?php echo number_format($total,2); ?></h2>
            <a href="checkout.php" class="btn-checkout">🛒 Proceed to Checkout</a>
        </div>

    <?php else: ?>
        <p class="empty-cart">Your cart is empty.</p>
    <?php endif; ?>
</div>

<style>
.cart-container { max-width: 1100px; margin: 50px auto; font-family: 'Poppins', sans-serif; }
h1 { text-align:center; color:#1976d2; margin-bottom:30px; }
.cart-cards { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
.cart-card {
    background:#fff; 
    border-radius:15px; 
    box-shadow:0 10px 25px rgba(0,0,0,0.1); 
    padding:20px; 
    width:250px; 
    text-align:center; 
    transition: transform 0.3s, box-shadow 0.3s;
}
.cart-card:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.2); }
.cart-card img { width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:15px;}
.cart-card h3 { font-size:18px; margin-bottom:10px; color:#333; }
.cart-card p { margin:5px 0; color:#555; font-size:16px; }
.cart-form { margin-top:10px; display:flex; justify-content:center; gap:5px; flex-wrap:wrap; }
.cart-form input[type=number] { width:60px; padding:5px; text-align:center; border-radius:5px; border:1px solid #ccc; }
.cart-form button { padding:7px 15px; color:#fff; border:none; border-radius:5px; cursor:pointer; transition:0.3s; }
.update-btn { background:#28a745; }
.update-btn:hover { background:#218838; }
.remove-btn { background:#dc3545; }
.remove-btn:hover { background:#c82333; }
.buy-now-btn { background:#ff6a00; }
.buy-now-btn:hover { background:#ff3d00; }
.cart-total { text-align:center; margin-top:30px; font-size:22px; font-weight:bold; color:#1976d2; }
.btn-checkout { display:inline-block; margin-top:20px; padding:12px 25px; background:#ff6a00; color:#fff; border-radius:8px; text-decoration:none; font-weight:600; transition:0.3s; }
.btn-checkout:hover { background:#ff3d00; }
.empty-cart { text-align:center; font-size:18px; color:#555; margin-top:50px; }
@media(max-width:768px) { .cart-cards { flex-direction:column; align-items:center; } .cart-card { width:90%; } }
</style>

<?php include 'footer.php'; ?>
