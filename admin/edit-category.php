<?php
include 'ad-header.php';
include 'db-connect.php';

// Get category ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid Category ID'); window.location='show-category.php';</script>";
    exit;
}

$id = $_GET['id'];

// Fetch category data
$result = $conn->query("SELECT * FROM categories WHERE id = $id");
if ($result->num_rows == 0) {
    echo "<script>alert('Category not found'); window.location='show-category.php';</script>";
    exit;
}

$category = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = $_POST['category_name'];

    // Only update the category name
    $sql = "UPDATE categories SET category_name='$category_name' WHERE id=$id";

    if ($conn->query($sql)) {
        echo "<script>alert('✅ Category updated successfully!'); window.location='show-category.php';</script>";
    } else {
        echo "<script>alert('❌ Database error: " . $conn->error . "');</script>";
    }
}
?>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
}

.cat-content {
    margin-left: 10px;
    width: calc(100% - 250px);
    min-height: 100vh;
    padding: 30px;
    box-sizing: border-box;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.category-form {
    width: 400px;
    padding: 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.category-form h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #555;
}

input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    color: #fff;
    background-color: #007bff;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}
</style>

<div class="cat-content">
    <form class="category-form" method="POST">
        <h2>✏️ Edit Category</h2>

        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="category_name" value="<?php echo htmlspecialchars($category['category_name']); ?>" required>
        </div>

        <button type="submit">Update Category</button>
    </form>
</div>
