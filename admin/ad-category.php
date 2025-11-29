<?php
include 'ad-header.php';
include 'db-connect.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = $_POST['category_name'];

    // Insert into database without image
    $sql = "INSERT INTO categories (category_name) VALUES ('$category_name')";
    if ($conn->query($sql)) {
        // Redirect to show-category.php after successful insert
        header("Location: show-category.php");
        exit();
    } else {
        echo "<script>alert('❌ Database error: " . $conn->error . "');</script>";
    }
}
?>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f4f4;
    margin: 0;
    display: flex;
}

/* Content next to sidebar */
.cat-content {
    margin-left: 50px;
    width: calc(100% - 250px);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 30px;
    background: #f4f4f4;
    box-sizing: border-box;
}

/* Form styling */
.category-form {
    width: 400px;
    padding: 30px 35px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.category-form h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Form fields */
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
    transition: border 0.3s;
}

input[type="text"]:focus {
    border-color: #007bff;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    color: #fff;
    background-color: #007bff;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background-color: #0056b3;
}
</style>

<div class="cat-content">
    <form class="category-form" method="POST">
        <h2>➕ Add Category</h2>

        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="category_name" placeholder="Enter category name" required>
        </div>

        <button type="submit">Add Category</button>
    </form>
</div>
