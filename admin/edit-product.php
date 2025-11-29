<?php
include 'ad-header.php';
include 'db-connect.php';

if (!isset($_GET['id'])) {
    header("Location: show-products.php");
    exit;
}

$product_id = $_GET['id'];

// Fetch product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $product_image = $product['product_image'];
    if (!empty($_FILES['product_image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . '_' . basename($_FILES['product_image']['name']);
        move_uploaded_file($_FILES['product_image']['tmp_name'], $target_dir . $file_name);
        $product_image = $file_name;
    }

    $update = $conn->prepare("UPDATE products SET product_name=?, category_id=?, price=?, description=?, product_image=? WHERE id=?");
    $update->bind_param("sisssi", $product_name, $category_id, $price, $description, $product_image, $product_id);

    if ($update->execute()) {
        echo "<script>alert('✅ Product updated successfully!'); window.location.href='show-product.php';</script>";
    } else {
        echo "<script>alert('❌ Something went wrong!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product | Admin</title>
<link rel="stylesheet" href="style.css">
<style>
    body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    display: flex;
}
/* Main Content wrapper next to sidebar */
.main-content {
    margin-left: 50px; /* same as sidebar width */
    padding: 30px 30px;
    min-height: 100px;
    background: linear-gradient(135deg, #ffffff);
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

/* Edit Form Box */
.add-product-container {
    width: 100%;
    max-width: 400px;
    background: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.add-product-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #007bff;
    font-weight: 600;
}

.add-product-container form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.add-product-container label {
    font-weight: 600;
    color: #333;
}

.add-product-container input,
.add-product-container select,
.add-product-container textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s;
}

.add-product-container input:focus,
.add-product-container select:focus,
.add-product-container textarea:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 6px rgba(0,123,255,0.3);
}

.add-product-container button {
    background: linear-gradient(135deg, #007bff, #00bfff);
    color: #fff;
    border: none;
    padding: 12px;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.add-product-container button:hover {
    background: linear-gradient(135deg, #0056b3, #0099ff);
    transform: translateY(-2px);
}

/* Current Image Preview */
.add-product-container img {
    margin-top: 5px;
    border-radius: 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
    .add-product-container {
        width: 100%;
        padding: 25px;
    }
}
</style>
</head>
<body>

<section class="main-content">
  <div class="add-product-container">
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

        <label>Select Category</label>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php
            $cat = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
            while ($row = $cat->fetch_assoc()) {
                $selected = ($row['id'] == $product['category_id']) ? "selected" : "";
                echo "<option value='{$row['id']}' $selected>{$row['category_name']}</option>";
            }
            ?>
        </select>

        <label>Price (₹)</label>
        <input type="number" name="price" value="<?= $product['price'] ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>

        <label>Product Image</label>
        <input type="file" name="product_image" accept="image/*">
        <?php if($product['product_image']): ?>
            <p>Current Image: <img src="uploads/<?= $product['product_image'] ?>" width="80"></p>
        <?php endif; ?>

        <button type="submit">Update Product</button>
    </form>
  </div>
</section>

</body>
</html>
