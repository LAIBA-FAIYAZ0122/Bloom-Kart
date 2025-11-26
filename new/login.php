<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - BloomScape</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-spa"></i>
                BloomScape
            </a>
            <div class="search-bar">
                <input type="text" placeholder="Discover beautiful flowers...">
            </div>
            <div class="header-actions">
                <a href="login.php" class="header-action">
                    <i class="fas fa-user"></i>
                    <span>Account</span>
                </a>
                <a href="cart.php" class="header-action">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Cart</span>
                    <span class="cart-count">0</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">All Flowers</a></li>
                <li><a href="signup.php">Sign Up</a></li>
                <li><a href="login.php" class="active">Login</a></li>
                <li><a href="cart.php">Cart</a></li>
            </ul>
        </div>
    </nav>

    <!-- Login Form -->
   <main class="container">
    <div class="form-container">
        <h2 class="form-title">Welcome Back</h2>
        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="submit-btn">
                <i class="fas fa-sign-in-alt"></i>
                Sign In
            </button>
            <div class="form-footer">
                <p>New to BloomScape? <a href="signup.php">Create an account</a></p>
            </div>
        </form>
    </div>
</main>


    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>BloomScape</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-heart"></i> Our Story</a></li>
                        <li><a href="#"><i class="fas fa-award"></i> Quality Promise</a></li>
                        <li><a href="#"><i class="fas fa-leaf"></i> Sustainability</a></li>
                        <li><a href="#"><i class="fas fa-newspaper"></i> Blog</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Customer Care</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-headset"></i> Contact Us</a></li>
                        <li><a href="#"><i class="fas fa-shipping-fast"></i> Delivery Info</a></li>
                        <li><a href="#"><i class="fas fa-exchange-alt"></i> Returns</a></li>
                        <li><a href="#"><i class="fas fa-question-circle"></i> FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-calendar-alt"></i> Subscription</a></li>
                        <li><a href="#"><i class="fas fa-gift"></i> Corporate Gifting</a></li>
                        <li><a href="#"><i class="fas fa-ring"></i> Wedding Services</a></li>
                        <li><a href="#"><i class="fas fa-building"></i> Event Decor</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Connect</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                        <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-pinterest"></i> Pinterest</a></li>
                        <li><a href="#"><i class="fab fa-tiktok"></i> TikTok</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 BloomScape. Crafted with <i class="fas fa-heart" style="color: #ff4081;"></i> for flower lovers worldwide.</p>
            </div>
        </div>
    </footer>
</body>
</html>