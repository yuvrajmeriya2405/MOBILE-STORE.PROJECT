<?php
include 'db-connect.php';
// include 'ad-header.php'; // Header jema <head> ane <body> tag start thaye chhe


?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Mobile-Store</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin-logo.php"><i class="fas fa-briefcase"></i> Logo Update</a></li>

            <li class="has-submenu">
                <a href="#"><i class="fas fa-list"></i> Categories</a>
                <ul class="submenu">
                    <li><a href="ad-category.php"><i class="fas fa-plus"></i> Add Category</a></li>
                    <li><a href="show-category.php"><i class="fas fa-eye"></i> Show Category</a></li>
                </ul>
            </li>

            <li class="has-submenu">
                <a href="#"><i class="fas fa-box"></i> Products</a>
                <ul class="submenu">
                    <li><a href="ad-product.php"><i class="fas fa-plus"></i> Add Product</a></li>
                    <li><a href="show-product.php"><i class="fas fa-eye"></i> Show Product</a></li>
                </ul>
            </li>

            <li><a href="view-orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="view-users.php"><i class="fas fa-users"></i> Users</a></li>
<li><a href="message.php"><i class="fas fa-comments"></i> Message</a></li>

            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>



</div>


<script>
    document.querySelectorAll('.has-submenu > a').forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            let submenu = this.nextElementSibling;
            if (submenu.style.display === "block") {
                submenu.style.display = "none";
            } else {
                submenu.style.display = "block";
            }
        });
    });
</script>