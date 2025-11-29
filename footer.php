<?php
// Check if user is logged in
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> E-Commerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

   <footer>
    <div class="footer-section">
        <!-- <div class="footer-logo">
            <img src="logo.png" alt="Logo">
            <span>Mobile Store</span>
        </div> -->
         <a href="index.php" class="logo">
        <i class="fa-solid fa-mobile-screen-button"></i> Mobile Store
    </a>
        <p>Best online mobile shopping website offering latest smartphones, accessories and deals.</p>
    </div>

    <div class="footer-section">
        <h3>Quick Links</h3>
        <a href="index.php">Home</a><br>
        <a href="#">Products</a><br>
        <a href="#">About Us</a><br>
        <a href="#">Contact Us</a>
    </div>

    <div class="footer-section">
        <h3>Contact Info</h3>
        <p>📞 +91 98765 43210</p>
        <p>✉️ support@mobilestore.com</p>
        <p>🏢 Surat, Gujarat, India</p>
    </div>

    <div class="footer-section">
        <h3>Follow Us</h3>
        <div class="social-icons">
            <a href="https://www.facebook.com" target="_blank">
                <img src="facebook.png" alt="Facebook">
            </a>
            <a href="https://www.instagram.com" target="_blank">
                <img src="instagram.jpeg" alt="Instagram">
            </a>
            <a href="https://t.me" target="_blank">
                <img src="telegram.jpg" alt="Telegram">
            </a>
        </div>
    </div>
</footer>

</body>
</html>
