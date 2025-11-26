<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloomScape - Premium Flower Boutique</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    /* Temporary Wishlist Button Styles */
    .wishlist-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        z-index: 2;
    }

    .wishlist-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .wishlist-btn i {
        font-size: 18px;
        color: #ccc;
        transition: all 0.3s ease;
    }

    .wishlist-btn.active i,
    .wishlist-btn:hover i {
        color: #ff4081;
    }

    .wishlist-btn.active {
        background: #fff0f5;
    }

    .product-image {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
    }

    .wishlist-count {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ff4081;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
    }

    .header-actions {
        display: flex !important;
        gap: 20px !important;
        align-items: center !important;
    }

    .header-action {
        display: flex !important;
        align-items: center;
        gap: 5px;
        color: #333;
        text-decoration: none;
        position: relative;
        padding: 8px 12px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .header-action:hover {
        background-color: #f5f5f5;
    }

    .header-action i {
        font-size: 18px;
    }

    /* Notification Styles */
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #4caf50;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        animation: slideInRight 0.3s ease;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
</style>
</head>
<body>
    <!-- Header -->
<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

    <!-- Hero Banner -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1>BloomScape</h1>
            <p>Where Flowers Bloom, So Does Hope</p>
            <a href="products.php" class="cta-button">Explore Collection</a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <h2 class="section-title">Featured Bouquets</h2>
        <div class="products-grid">
            <!-- Product 1 - Roses -->
            <div class="product-card" data-id="1">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1563241527-3004b7be0ffd?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Red Roses">
                    <div class="product-badge">Popular</div>
                    <button class="wishlist-btn" data-id="1">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Eternal Rose Elegance Bouquet</h3>
                    <div class="product-price">$89.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        (4.7)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 2 - Sunflowers -->
            <div class="product-card" data-id="2">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1548291616-bfccc8db731d?ixlib=rb-4.1.0&auto=format&fit=crop&w=500&q=80" alt="Sunflowers">
                    <div class="product-badge">New</div>
                    <button class="wishlist-btn" data-id="2">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Sunshine Sunflower Collection</h3>
                    <div class="product-price">$65.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        (4.2)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 3 - Lilies -->
            <div class="product-card" data-id="3">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1631407779166-86952be9dbd7?ixlib=rb-4.1.0&auto=format&fit=crop&w=500&q=80" alt="White Lilies">
                    <button class="wishlist-btn" data-id="3">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Pure White Lily Symphony</h3>
                    <div class="product-price">$95.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        (4.9)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 4 - Mixed Flowers -->
            <div class="product-card" data-id="4">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1642728265490-2ea6c3320880?ixlib=rb-4.1.0&auto=format&fit=crop&w=500&q=80" alt="Mixed Flowers">
                    <div class="product-badge">Best Seller</div>
                    <button class="wishlist-btn" data-id="4">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Seasonal Garden Medley</h3>
                    <div class="product-price">$75.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        (4.5)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 5 - Tulips -->
            <div class="product-card" data-id="5">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1561181226-e8a7edd504c6?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687" alt="Tulips">
                    <button class="wishlist-btn" data-id="5">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Dutch Tulip Paradise</h3>
                    <div class="product-price">$69.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        (4.3)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 6 - Orchids -->
            <div class="product-card" data-id="6">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1562133558-4a3906179c67?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=735" alt="Orchids">
                    <div class="product-badge">Exotic</div>
                    <button class="wishlist-btn" data-id="6">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Royal Orchid Elegance</h3>
                    <div class="product-price">$120.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        (4.6)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 7 - Carnations -->
            <div class="product-card" data-id="7">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1657194773759-15058c9423b4?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1074" alt="Carnations">
                    <button class="wishlist-btn" data-id="7">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Pink Carnation Dream</h3>
                    <div class="product-price">$55.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        (4.1)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 8 - Peonies -->
            <div class="product-card" data-id="8">
                <div class="product-image">
                    <img src="https://plus.unsplash.com/premium_photo-1664471481538-17c0f0d8847a?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=688" alt="Peonies">
                    <button class="wishlist-btn" data-id="8">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Pink Peony Paradise</h3>
                    <div class="product-price">$99.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        (5.0)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <h2 class="section-title">Best Sellers</h2>
        <div class="products-grid">
            <!-- Product 9 - Daisies -->
            <div class="product-card" data-id="9">
                <div class="product-image">
                    <img src="https://plus.unsplash.com/premium_photo-1667867937010-77fd5161cf8d?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1173" alt="Daisies">
                    <button class="wishlist-btn" data-id="9">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Fresh Daisy Delight</h3>
                    <div class="product-price">$45.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        (4.0)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 10 - Hydrangeas -->
            <div class="product-card" data-id="10">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1549100789-756142409c2e?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1171" alt="Hydrangeas">
                    <button class="wishlist-btn" data-id="10">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Blue Hydrangea Heaven</h3>
                    <div class="product-price">$79.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        (4.5)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 11 - Lavender -->
            <div class="product-card" data-id="11">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1565011523534-747a8601f10a?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687" alt="Lavender">
                    <button class="wishlist-btn" data-id="11">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Lavender Fields Bouquet</h3>
                    <div class="product-price">$68.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        (4.2)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 12 - Iris -->
            <div class="product-card" data-id="12">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1545587195-1e3e88335c39?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687" alt="Iris">
                    <button class="wishlist-btn" data-id="12">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Purple Iris Majesty</h3>
                    <div class="product-price">$72.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        (4.4)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <h2 class="section-title">Special Occasion Flowers</h2>
        <div class="products-grid">
            <!-- Product 13 - Anniversary Roses -->
            <div class="product-card" data-id="13">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1503652601-557d07733ddc?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687" alt="Anniversary Roses">
                    <div class="product-badge">Anniversary</div>
                    <button class="wishlist-btn" data-id="13">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Romantic Red Roses</h3>
                    <div class="product-price">$125.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        (4.9)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 14 - Birthday Flowers -->
            <div class="product-card" data-id="14">
                <div class="product-image">
                    <img src="https://plus.unsplash.com/premium_photo-1677005708723-c0dabb815e4b?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym91cXVldHxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Birthday Flowers">
                    <div class="product-badge">Birthday</div>
                    <button class="wishlist-btn" data-id="14">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Happy Birthday Bouquet</h3>
                    <div class="product-price">$85.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        (4.6)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 15 - Wedding Flowers -->
            <div class="product-card" data-id="15">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Wedding Flowers">
                    <div class="product-badge">Wedding</div>
                    <button class="wishlist-btn" data-id="15">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Bridal White Collection</h3>
                    <div class="product-price">$199.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        (5.0)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Product 16 - Get Well Soon -->
            <div class="product-card" data-id="16">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1491147334573-44cbb4602074?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Get Well Soon">
                    <div class="product-badge">Get Well</div>
                    <button class="wishlist-btn" data-id="16">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Cheerful Get Well Bouquet</h3>
                    <div class="product-price">$65.99</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        (4.3)
                    </div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
<script src="index.js"></script>
</body>
</html>