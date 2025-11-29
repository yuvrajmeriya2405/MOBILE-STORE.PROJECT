<?php
include 'db-connect.php';
include 'ad-header.php'; // Admin sidebar/header
?>

<div class="dashboard-main">
    <h1>Welcome, Admin 👋</h1>

    <?php
    // Fetch data
    $total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
    $total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
    $total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
    $total_wishlist = $conn->query("SELECT COUNT(*) as total FROM wishlist")->fetch_assoc()['total'];
    $total_categories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
    // $total_paid_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE payment_status='Paid'")->fetch_assoc()['total'];
    ?>

    <div class="dashboard-cards">
        <div class="card gradient-blue">
            <i class="fas fa-box-open card-icon"></i>
            <h3>Total Products</h3>
            <p class="count"><?php echo $total_products; ?></p>
        </div>

        <div class="card gradient-green">
            <i class="fas fa-users card-icon"></i>
            <h3>Total Users</h3>
            <p class="count"><?php echo $total_users; ?></p>
        </div>

        <div class="card gradient-purple">
            <i class="fas fa-shopping-cart card-icon"></i>
            <h3>Total Orders</h3>
            <p class="count"><?php echo $total_orders; ?></p>
        </div>

        <div class="card gradient-red">
            <i class="fas fa-heart card-icon"></i>
            <h3>Wishlist Items</h3>
            <p class="count"><?php echo $total_wishlist; ?></p>
        </div>

        <div class="card gradient-orange">
            <i class="fas fa-tags card-icon"></i>
            <h3>Total Categories</h3>
            <p class="count"><?php echo $total_categories; ?></p>
        </div>

        <div class="card gradient-teal">
            <i class="fas fa-wallet card-icon"></i>
            <h3>Paid Orders</h3>
            <p class="count"><?php echo $total_orders; ?></p>
        </div>
    </div>
</div>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
    }

    .dashboard-main {
        max-width: 1200px;
        margin: 50px auto;
        font-family: 'Poppins', sans-serif;
    }

    /* Main Heading */
    .dashboard-main h1 {
        color: #007bff;
        margin-bottom: 30px;
        font-weight: 600;
        font-size: 32px;
        text-align: center;
    }

    /* Cards Container */
    .dashboard-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        justify-content: center;
        padding: 10px 0;
    }

    /* Single Card */
    .card {
        background: #fff;
        padding: 25px 20px;
        width: 220px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    }

    /* Card Gradient Backgrounds */
    .gradient-blue {
        background: linear-gradient(135deg, #007bff, #00c6ff);
    }

    .gradient-green {
        background: linear-gradient(135deg, #28a745, #85e085);
    }

    .gradient-purple {
        background: linear-gradient(135deg, #6f42c1, #d39be3);
    }

    .gradient-red {
        background: linear-gradient(135deg, #ff4b2b, #ff416c);
    }

    .gradient-orange {
        background: linear-gradient(135deg, #ffb347, #ffcc33);
    }

    .gradient-teal {
        background: linear-gradient(135deg, #20c997, #63e2c6);
    }

    /* Card Icon */
    .card-icon {
        font-size: 36px;
        margin-bottom: 12px;
        opacity: 0.9;
    }

    /* Card Title */
    .card h3 {
        font-size: 18px;
        margin-bottom: 8px;
    }

    /* Count Number */
    .card .count {
        font-size: 28px;
        font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-cards {
            flex-direction: column;
            gap: 20px;
            align-items: center;
        }

        .card {
            width: 80%;
        }
    }
</style>