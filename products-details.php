<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_GET['product_id'])) {
    header("Location: brand.php");
    exit;
}

$product_id = intval($_GET['product_id']);

// Fetch product details
$res = $conn->query("SELECT * FROM products WHERE id = $product_id");
if ($res->num_rows == 0) {
    echo "<p style='text-align:center;'>Product not found.</p>";
    include 'footer.php';
    exit;
}

$p = $res->fetch_assoc();
$images = explode(',', $p['product_image']); // comma-separated images
?>

<section class="product-details-section">
    <div class="product-card-detail">
        <!-- Left: Image carousel -->
        <div class="product-image">
            <img id="mainImage" src="admin/uploads/<?php echo trim($images[0]); ?>"
                alt="<?php echo $p['product_name']; ?>">

            <!-- Wishlist heart on top-right -->
            <form method="POST" action="wishlist-ad.php" class="wishlist-form">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <span class="heart-btn">
                    <span class="heart-icon">&#9825;</span>
                </span>
            </form>

            <?php if (count($images) > 1): ?>
                <div class="thumbnail-container">
                    <?php foreach ($images as $img): ?>
                        <img class="thumbnail" src="admin/uploads/<?php echo trim($img); ?>"
                            alt="<?php echo $p['product_name']; ?>">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Product info -->
        <div class="product-info">
            <h2><?php echo htmlspecialchars($p['product_name']); ?></h2>
            <p class="price">₹<?php echo $p['price']; ?></p>
            <p class="description"><?php echo $p['description']; ?></p>

            <div class="buttons">
                <!-- Buy Now -->
                <form method="POST" action="checkout.php" style="flex:1;">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <input type="hidden" name="price" value="<?php echo $p['price']; ?>"> <!-- Add this -->
                    <button type="submit" class="btn buy-now">Buy Now</button>
                </form>

                <!-- Add to Cart -->
                <form method="POST" action="add-to-cart.php" style="flex:1;">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" class="btn add-to-cart">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .product-details-section {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
        font-family: 'Poppins', sans-serif;
    }

    .product-card-detail {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        padding: 25px;
        max-width: 1200px;

    }

    .product-image {
        flex: 1;
        min-width: 300px;
        max-width: 450px;
        position: relative;
    }

    .product-image img#mainImage {
        width: 100%;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-image img#mainImage:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    /* Heart wishlist on top-right */
    .heart-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 28px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .heart-icon {
        color: #ccc;
        font-size: 32px;
        transition: transform 0.3s, color 0.3s;
    }

    .heart-btn.liked .heart-icon {
        color: #e74c3c;
        animation: popHeart 0.4s forwards;
    }

    @keyframes popHeart {
        0% {
            transform: scale(1) rotate(0deg);
        }

        30% {
            transform: scale(1.5) rotate(-15deg);
        }

        60% {
            transform: scale(1.2) rotate(10deg);
        }

        100% {
            transform: scale(1.3) rotate(0deg);
        }
    }

    /* Thumbnails */
    .thumbnail-container {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        flex-wrap: wrap;
    }

    .thumbnail-container img.thumbnail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border 0.3s, transform 0.3s;
    }

    .thumbnail-container img.thumbnail:hover {
        border: 2px solid #007bff;
        transform: scale(1.05);
    }

    .product-info {
        flex: 1;
        min-width: 300px;
        max-width: 500px;
    }

    .product-info h2 {
        font-size: 28px;
        color: #007bff;
        margin-bottom: 15px;
    }

    .product-info .price {
        font-size: 22px;
        font-weight: 600;
        color: #28a745;
        margin-bottom: 15px;
    }

    .product-info .description {
        font-size: 16px;
        color: #555;
        line-height: 1.5;
        margin-bottom: 25px;
    }

    .buttons {
        display: flex;
        gap: 15px;
    }

    /* Buy Now Button */
    .btn.buy-now {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        background: linear-gradient(135deg, #007bff, #00bfff);
        color: #fff;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn.buy-now:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        background: linear-gradient(135deg, #0056b3, #0099ff);
    }

    /* Add to Cart Button */
    .btn.add-to-cart {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        background: linear-gradient(135deg, #ff9f00, #ff6f00);
        color: #fff;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn.add-to-cart:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        background: linear-gradient(135deg, #cc7a00, #e65c00);
    }

    @media (max-width:768px) {
        .product-card-detail {
            flex-direction: column;
            align-items: center;
        }

        .product-image,
        .product-info {
            max-width: 100%;
        }
    }
</style>

<script>
    // Thumbnail click changes main image
    const mainImage = document.getElementById('mainImage');
    const thumbnails = document.querySelectorAll('.thumbnail');
    thumbnails.forEach(th => th.addEventListener('click', () => mainImage.src = th.src));

    // Heart wishlist animation + submit form
    document.querySelectorAll('.heart-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            this.classList.toggle('liked'); // red heart animation
            this.closest('form').submit();  // submit to wishlist-ad.php
        });
    });
</script>

<?php include 'footer.php'; ?>