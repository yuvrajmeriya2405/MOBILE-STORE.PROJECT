<?php
include 'ad-header.php';
include 'db-connect.php';

// Fetch products with category name
$query = "
    SELECT p.id, p.product_name, c.category_name, p.price 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Products | Admin</title>
<link rel="stylesheet" href="style.css">
<style>
/* ===== Body & Layout ===== */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    min-height: 100vh;
    background: #f4f6f8;
}


/* ===== Main Content ===== */
.main-content {
    margin-left: 50px; /* same as sidebar width */
    padding: 30px 40px;
    flex: 1;
}

/* ===== Container ===== */
.view-products-container {
    background: #fff;
    border-radius: 12px;
    padding: 25px 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.view-products-container h2 {
    text-align: center;
    color: #091f37ff;
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: 600;
}

/* ===== Table ===== */
.table-wrapper {
    overflow-x: auto;
    max-width: 100%;
}

.table-scroll {
    max-height: 70vh; /* vertical scroll if table is too long */
    overflow-y: auto;
    display: block;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
    border-radius: 10px;
    overflow: hidden;
}

table thead {
    background: #007bff;
    color: #fff;
}

table th, table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
}

/* ===== Action Buttons ===== */
.action-btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    font-size: 14px;
    margin: 0 3px;
    transition: 0.3s;
}

.edit-btn {
    background: #28a745;
}

.delete-btn {
    background: #dc3545;
}

.edit-btn:hover {
    background: #218838;
}

.delete-btn:hover {
    background: #c82333;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }

    .view-products-container {
        padding: 20px;
    }

    table th, table td {
        font-size: 14px;
        padding: 10px;
    }
}
</style>
</head>
<body>

<section class="main-content">
  <div class="view-products-container">
    <h2>All Products</h2>
    <div class="table-wrapper table-scroll">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  echo "
                  <tr>
                      <td>{$row['id']}</td>
                      <td>{$row['product_name']}</td>
                      <td>{$row['category_name']}</td>
                      <td>{$row['price']}</td>
                      <td>
                          <a href='edit-product.php?id={$row['id']}' class='action-btn edit-btn'>Edit</a>
                          <a href='delete-product.php?id={$row['id']}' class='action-btn delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                      </td>
                  </tr>";
              }
          } else {
              echo "<tr><td colspan='5'>No products found!</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

</body>
</html>
