

<nav class="navbar">
    <div class="container">
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">All Flowers</a></li>

            <?php if (isset($_SESSION['user_name'])): ?>
                <li><a href="#">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 🌿</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="signup.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'signup.php' ? 'active' : ''; ?>">Sign Up</a></li>
                <li><a href="login.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>">Login</a></li>
            <?php endif; ?>

            <li><a href="cart.php">Cart</a></li>
        </ul>
    </div>
</nav>
