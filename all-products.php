<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_GET['category_id'])) {
    header("Location: brand.php");
    exit;
}

$category_id = intval($_GET['category_id']);

// Get category name
$catRes = $conn->query("SELECT category_name FROM categories WHERE id = $category_id");
$category_name = ($catRes->num_rows > 0) ? $catRes->fetch_assoc()['category_name'] : 'Category';

// Fetch all products in this category
$products = $conn->query("SELECT * FROM products WHERE category_id = $category_id ORDER BY id DESC");
?>

<section class="brands-section">
    <h2 class="section-title">Products in: <?php echo htmlspecialchars($category_name); ?></h2>

    <div class="product-wrapper">
        <?php
        if ($products->num_rows > 0) {
            while ($p = $products->fetch_assoc()) {
                ?>
                <div class="single-product">
                    <a href="products-details.php?product_id=<?php echo $p['id']; ?>">
                        <div class="product-image">
                            <img src="admin/uploads/<?php echo $p['product_image']; ?>" alt="<?php echo $p['product_name']; ?>">
                        </div>
                        <h4><?php echo $p['product_name']; ?></h4>
                        <p class="price">₹<?php echo $p['price']; ?></p>
                    </a>
                </div>
                <?php
            }
        } else {
            echo "<p class='no-product'>No products found in this category.</p>";
        }
        ?>
    </div>
</section>

<style>
/* ===== Section Styles ===== */
.brands-section {
    padding: 50px 20px;
    max-width: 1300px;
    margin: auto;
}

.section-title {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    color: #121b25ff;
    margin-bottom: 40px;
}

/* ===== Product Grid ===== */
.product-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
}

.single-product {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    width: 230px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.single-product:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

.product-image {
    width: 100%;
    height: 200px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding: 10px;
    background: #fff;
}

.product-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.single-product h4 {
    font-size: 17px;
    font-weight: 600;
    color: #121b25ff;
    margin: 12px 0 5px;
}

.single-product .price {
    font-size: 15px;
    font-weight: 600;
    color: #28a745;
    margin-bottom: 15px;
}

.no-product {
    text-align: center;
    font-size: 16px;
    color: #555;
    margin-top: 20px;
}

/* ===== Responsive ===== */
@media (max-width: 1200px) {
    .single-product { width: 200px; }
}

@media (max-width: 992px) {
    .single-product { width: 180px; }
}

@media (max-width: 768px) {
    .single-product { width: 45%; }
}

@media (max-width: 480px) {
    .single-product { width: 90%; }
}
</style>

<?php include 'footer.php'; ?>
