<?php
// Include database connection
include 'db-connect.php';

// Check if product ID is provided
if (!isset($_GET['id'])) {
    // Redirect back to show-products if no ID
    header("Location: show-products.php");
    exit;
}

$product_id = intval($_GET['id']); // Ensure integer

// 1️⃣ First, fetch product image (if exists) to delete it from server
$stmt = $conn->prepare("SELECT product_image FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $image_file = $row['product_image'];

    // Delete image file from 'uploads' folder
    if (!empty($image_file) && file_exists("uploads/" . $image_file)) {
        unlink("uploads/" . $image_file);
    }

    // 2️⃣ Now, delete product from database
    $del = $conn->prepare("DELETE FROM products WHERE id = ?");
    $del->bind_param("i", $product_id);

    if ($del->execute()) {
        echo "<script>alert('✅ Product deleted successfully!'); window.location.href='show-product.php';</script>";
    } else {
        echo "<script>alert('❌ Something went wrong while deleting product.'); window.location.href='show-product.php';</script>";
    }
} else {
    // Product not found
    echo "<script>alert('❌ Product not found!'); window.location.href='show-product.php';</script>";
}

?>
