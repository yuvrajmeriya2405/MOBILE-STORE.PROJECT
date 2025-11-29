<?php
include 'ad-header.php';
include 'db-connect.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $product_name = $_POST['product_name'];
  $category_id = $_POST['category_id'];
  $price = $_POST['price'];
  $description = $_POST['description'];
  $product_image = '';

  // Upload Image
  if (!empty($_FILES['product_image']['name'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }
    $file_name = time() . '_' . basename($_FILES['product_image']['name']);
    $target_file = $target_dir . $file_name;
    move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file);
    $product_image = $file_name;
  }

  // Insert into DB
  $stmt = $conn->prepare("INSERT INTO products (product_name, category_id, price, description, product_image) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sisss", $product_name, $category_id, $price, $description, $product_image);

  if ($stmt->execute()) {
    echo "<script>alert('✅ Product added successfully!'); window.location.href='show-product.php';</script>";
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
  <title>Add Product | Admin</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fff;
      margin: 0;
      display: flex;
    }

    /* ✅ Adjust for sidebar */
    .main-content {
      margin-left: 250px;
      /* same width as your sidebar */
      padding: 10px;
      width: 800px;
      min-height: 100vh;
      background: linear-gradient(135deg, #ffffff);
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    /* ✅ Product Form Box */
    .add-product-container {
      background: #fff;
      padding: 35px 40px;
      width: 100%;
      max-width: 800px;
      /* fixed proper width */
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .add-product-container:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }

    .add-product-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #222;
      font-size: 26px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .add-product-container form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .add-product-container label {
      font-weight: 500;
      color: #333;
    }

    .add-product-container input,
    .add-product-container select,
    .add-product-container textarea {
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      width: 100%;
      transition: border 0.3s, box-shadow 0.3s;
      background-color: #fafafa;
    }

    .add-product-container input:focus,
    .add-product-container select:focus,
    .add-product-container textarea:focus {
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
      outline: none;
      background-color: #fff;
    }

    .add-product-container textarea {
      resize: none;
    }

    .add-product-container button {
      background: #007bff;
      color: #fff;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      transition: background 0.3s, transform 0.2s;
    }

    .add-product-container button:hover {
      background: #0056b3;
      transform: scale(1.03);
    }

    /* ✅ Responsive Design */
    @media (max-width: 992px) {
      .main-content {
        margin-left: 220px;
        padding: 25px;
      }
    }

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
      <h2>Add New Product</h2>
      <form method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="product_name" placeholder="Enter product name" required>

        <label>Select Category</label>
        <select name="category_id" required>
          <option value="">-- Select Category --</option>
          <?php
          $cat = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
          while ($row = $cat->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['category_name']}</option>";
          }
          ?>
        </select>

        <label>Price (₹)</label>
        <input type="number" name="price" placeholder="Enter price" required>

        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Enter product description..."></textarea>

        <label>Product Image</label>
        <input type="file" name="product_image" accept="image/*">

        <button type="submit">Add Product</button>
      </form>
    </div>
  </section>

</body>

</html>