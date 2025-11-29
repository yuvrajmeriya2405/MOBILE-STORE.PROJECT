<?php
session_start();
include 'db.php';
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch wishlist items for the user
$sql = "SELECT w.id AS wishlist_id, p.id AS product_id, p.product_name, p.price, p.product_image, p.description
        FROM wishlist w
        JOIN products p ON w.product_id = p.id
        WHERE w.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2 class="wishlist-title">💖 My Wishlist</h2>

<?php if($result->num_rows > 0): ?>
<div class="wishlist-container">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="wishlist-card">
            <img src="admin/uploads/<?php echo htmlspecialchars($row['product_image']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
            <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <div class="price">₹<?php echo number_format($row['price'],2); ?></div>
            <form method="POST" action="remove-wishlist.php">
                <input type="hidden" name="wishlist_id" value="<?php echo $row['wishlist_id']; ?>">
                <button type="submit" class="remove-btn"><i class="fa fa-trash"></i> Remove</button>
            </form>
        </div>
    <?php endwhile; ?>
</div>
<?php else: ?>
<div class="empty-msg">
    <p>Your wishlist is empty 😔</p>
    <a href="all-products.php" class="continue-btn">Continue Shopping</a>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>

<style>
/* Wishlist Title */
.wishlist-title {
    text-align: center;
    color: #ff4b2b;
    margin: 50px 0 30px;
    font-size: 36px;
    font-weight: 700;
    letter-spacing: 1px;
    text-shadow: 2px 2px 10px rgba(255,75,43,0.2);
}

/* Wishlist Container - Grid Layout */
.wishlist-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    max-width: 1200px;
    margin: auto;
    padding: 20px;
}

/* Card Styling */
.wishlist-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    text-align: center;
    padding: 20px;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.wishlist-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

/* Product Image */
.wishlist-card img {
    width: 80%;
    height: 220px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
    transition: transform 0.3s ease;
}

.wishlist-card:hover img {
    transform: scale(1.05);
}

/* Product Name */
.wishlist-card h3 {
    font-size: 18px;
    color: #121b25;
    font-weight: 600;
    margin-bottom: 8px;
    min-height: 48px; /* ensures uniform card heights */
}

/* Description */
.wishlist-card p {
    font-size: 14px;
    color: #555;
    height: 45px; /* uniform height */
    overflow: hidden;
    margin-bottom: 10px;
}

/* Price */
.wishlist-card .price {
    font-weight: 700;
    color: #28a745;
    font-size: 16px;
    margin-bottom: 15px;
}

/* Remove Button */
.remove-btn {
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 14px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.remove-btn:hover {
    background: linear-gradient(135deg, #ff1f00, #ff2969);
    transform: scale(1.05);
}

/* Empty Wishlist Message */
.empty-msg {
    text-align: center;
    margin-top: 80px;
    color: #555;
}

.empty-msg p {
    font-size: 18px;
    margin-bottom: 20px;
}

/* Continue Shopping Button */
.continue-btn {
    display: inline-block;
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    color: #fff;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 16px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.continue-btn:hover {
    background: linear-gradient(135deg, #ff1f00, #ff2969);
    transform: scale(1.05);
}

/* Responsive */
@media (max-width: 768px) {
    .wishlist-title {
        font-size: 28px;
    }
    .wishlist-container {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        padding: 10px;
        gap: 15px;
    }
    .wishlist-card img {
        height: 180px;
    }
    .wishlist-card p {
        height: auto;
    }
}
</style>
