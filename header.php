<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

// Fetch logo from database
$logoQuery = mysqli_query($conn, "SELECT site_logo FROM settings WHERE id = 1");
$logoData = mysqli_fetch_assoc($logoQuery);
$site_logo = isset($logoData['site_logo']) && !empty($logoData['site_logo'])
    ? $logoData['site_logo']
    : 'uploads/default-logo.png'; // fallback logo
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Store</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f7fa;
        }

        /* HEADER */
        header {
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 70px;
            background: linear-gradient(90deg, #1a73e8, #673ab7);
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.25);
            transition: 0.3s ease;
        }

        /* LOGO */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            font-size: 26px;
            font-weight: 700;
        }

        .logo img {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.7);
            transition: 0.4s ease;
        }

        .logo img:hover {
            transform: rotate(10deg) scale(1.1);
            box-shadow: 0 0 25px #ffe082;
        }

        .logo span {
            color: #fff;
        }

        .logo .highlight {
            color: #ffe082;
        }

        /* NAVIGATION */
        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            letter-spacing: 0.3px;
            position: relative;
            transition: color 0.3s ease;
        }

        nav ul li a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0%;
            height: 2px;
            background: #060c33ff;
            transition: width 0.3s ease;
        }

        nav ul li a:hover {
            color: #182140ff;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* SEARCH BOX */
        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            padding: 6px 15px;
            transition: 0.3s ease;
            box-shadow: inset 0 0 5px rgba(255, 255, 255, 0.4);
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            color: #fff;
            font-size: 15px;
            width: 170px;
        }

        .search-box input::placeholder {
            color: #f1f1f1;
        }

        .search-box button {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 17px;
        }

        .search-box:focus-within {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px #ffe082;
        }

        /* USER AREA */
        .right-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            padding: 6px 14px;
            border-radius: 25px;
            color: #fff;
            font-weight: 500;
        }

        .user-info i {
            color: #ffe082;
        }

        .logout-btn,
        .login-btn {
            background: #ffe082;
            color: #222;
            padding: 6px 16px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .logout-btn:hover,
        .login-btn:hover {
            background: #fff;
            color: #1a73e8;
            transform: scale(1.05);
        }

        /* MENU TOGGLE */
        .menu-toggle {
            display: none;
            font-size: 28px;
            color: #fff;
            cursor: pointer;
        }

        /* RESPONSIVE */
        @media(max-width:950px) {
            header {
                padding: 15px 25px;
            }

            nav ul {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: linear-gradient(180deg, #1a73e8, #673ab7);
                padding: 25px 0;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.4);
            }

            nav ul.active {
                display: flex;
            }

            .menu-toggle {
                display: block;
            }

            .search-box {
                display: none;
            }

            .user-info span {
                display: none;
            }
        }

        /* SHRINK HEADER */
        header.shrink {
            padding: 10px 60px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            background: linear-gradient(90deg, #3b82f6, #7c3aed);
        }
    </style>
</head>

<body>
    <header id="main-header">
        <!-- LOGO -->
        <a href="index.php" class="logo">
            <img src="<?php echo htmlspecialchars($site_logo); ?>" alt="Mobile Store Logo">
            <span>Mobile<span class="highlight">Store</span></span>
        </a>

        <!-- MENU TOGGLE -->
        <div class="menu-toggle" onclick="toggleMenu()"><i class="fa-solid fa-bars"></i></div>

        <!-- NAVIGATION -->
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about-us.php">About-Us</a></li>
                <li><a href="brand.php">Category</a></li>
                <li><a href="my-wishlist.php">Wishlist</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="my-orders.php">Orders</a></li>
                <li><a href="profile-update.php">Profile</a></li>
                <li><a href="contact.php">Contact-us</a></li>
            </ul>
        </nav>

        <!-- RIGHT SECTION -->
        <div class="right-section">
            <form action="search.php" method="GET" class="search-box">
                <input type="text" name="query" placeholder="Search mobiles..." required>
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <?php if (isset($_SESSION['user_name'])): ?>
                <div class="user-info">
                    <i class="fa-solid fa-user"></i>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-btn"><i class="fa-solid fa-user"></i> Login</a>
            <?php endif; ?>
        </div>
    </header>

    <script>
        function toggleMenu() {
            document.querySelector("nav ul").classList.toggle("active");
        }
        window.addEventListener("scroll", function () {
            document.getElementById("main-header").classList.toggle("shrink", window.scrollY > 60);
        });
    </script>
</body>

</html>
