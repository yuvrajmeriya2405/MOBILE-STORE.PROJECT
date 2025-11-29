<?php
include 'ad-header.php';
include 'db-connect.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid Category ID'); window.location='show-category.php';</script>";
    exit;
}

$id = (int)$_GET['id']; // cast to integer for safety

// Delete only the category record (leave the image in uploads/)
if ($conn->query("DELETE FROM categories WHERE id = $id")) {
    echo "<script>alert('✅ Category deleted successfully!'); window.location='show-category.php';</script>";
} else {
    echo "<script>alert('❌ Error deleting category: " . $conn->error . "'); window.location='show-category.php';</script>";
}
?>
