<?php
session_start();

// LOGIN CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';
include 'header.php';
?>

<br><br>

<!-- MAIN CONTENT -->
<section class="slider-section">
    <div class="slider">
        <div class="slides">
            <div class="slide active"><img src="banner1.jpg" alt="Mobile 1"></div>
            <div class="slide"><img src="banner3.jpg" alt="Mobile 2"></div>
            <div class="slide"><img src="banner1.jpg" alt="Mobile 3"></div>
        </div>

        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>

        <div class="dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </div>
</section>

<section class="products">
    <h2 class="section-title">Latest Mobiles</h2>
    <div class="product-grid">
        <?php
        // Show only latest 5 products
        $products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
        if ($products->num_rows > 0):
            while($product = $products->fetch_assoc()):
        ?>
            <div class="product-card">
                <img src="admin/uploads/<?php echo htmlspecialchars($product['product_image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                <p>₹<?php echo number_format($product['price'], 2); ?></p>
                <!-- Redirect to product-detail.php with product ID -->
                <form method="GET" action="products-details.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="btn">View Details</button>
                </form>
            </div>
        <?php
            endwhile;
        else:
        ?>
            <p style="text-align:center;">No products found.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
<script src="slider.js"></script>
