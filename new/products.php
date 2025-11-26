<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Flowers | BloomScape</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Wishlist Button Styling */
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

        /* Header Actions Fix */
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

        /* Product Modal */
        .product-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            max-width: 900px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            color: #333;
            cursor: pointer;
            z-index: 1001;
            background: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* MODAL WISHLIST BUTTON POSITION CHANGED */
        .modal-wishlist-btn {
            position: absolute;
            top: 15px;
            right: 70px; /* Close button ke left mein */
            background: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            color: #ccc;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .modal-wishlist-btn:hover,
        .modal-wishlist-btn.active {
            background: #fff0f5;
            color: #ff4081;
            transform: scale(1.1);
        }

        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 30px;
        }

        .product-gallery img {
            width: 100%;
            border-radius: 10px;
        }

        .product-info h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #333;
        }

        .product-price {
            font-size: 24px;
            color: #ff4081;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .product-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .product-features {
            margin-bottom: 20px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            padding: 5px 0;
            color: #555;
        }

        .feature-list li i {
            color: #ff4081;
            margin-right: 10px;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            padding: 40px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 18px;
            opacity: 0.9;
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
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>All Flowers</h1>
            <p>Discover our beautiful collection of fresh flowers</p>
        </div>
    </section>

    <!-- Products Grid -->
    <main class="container">
        <div class="products-grid" id="productsGrid">
            <!-- Products will be loaded here -->
        </div>
    </main>

    <!-- Product Modal -->
    <div class="product-modal" id="productModal">
        <div class="modal-content">
            <!-- WISHLIST BUTTON POSITION CHANGED - Close button ke left mein -->
            <button class="modal-wishlist-btn" id="modalWishlistBtn">
                <i class="far fa-heart"></i>
            </button>
            <span class="close-modal" id="closeModal">&times;</span>
            <div class="product-details" id="modalContent">
                <!-- Modal content will be loaded here -->
            </div>
        </div>
    </div>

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

    <script>
        // Products Data - Same as before
        const products = [
            {
                id: '1',
                title: 'Eternal Rose Elegance Bouquet',
                price: '$89.99',
                image: 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                category: 'roses',
                occasion: 'anniversary',
                rating: 4.7,
                description: 'A stunning bouquet of premium red roses symbolizing eternal love and passion. Perfect for romantic occasions and anniversaries.',
                features: [
                    '12 Premium light pink Roses',
                    'Fresh Eucalyptus Leaves',
                    'Elegant Wrapping',
                    'Lasts 7-10 Days',
                    'Free Delivery'
                ]
            },
            {
                id: '2',
                title: 'Sunshine Sunflower Collection',
                price: '$65.99',
                image: 'https://images.unsplash.com/photo-1548291616-bfccc8db731d?ixlib=rb-4.1.0&auto=format&fit=crop&w=500&q=80',
                category: 'sunflowers',
                occasion: 'birthday',
                rating: 4.2,
                description: 'Bright and cheerful sunflowers that bring sunshine to any room. Perfect for birthdays and celebrations.',
                features: [
                    '8 Fresh Sunflowers',
                    'Seasonal Greens',
                    'Vase Included',
                    'Lasts 5-7 Days',
                    'Same Day Delivery'
                ]
            },
            {
                id: '3',
                title: 'Pure White Lily Symphony',
                price: '$95.99',
                image: 'https://images.unsplash.com/photo-1631407779166-86952be9dbd7?ixlib=rb-4.1.0&auto=format&fit=crop&w=500&q=80',
                category: 'lilies',
                occasion: 'wedding',
                rating: 4.9,
                description: 'Elegant white lilies that symbolize purity and beauty. Ideal for weddings and formal events.',
                features: [
                    '6 White Lilies',
                    'Baby\'s Breath',
                    'Premium Packaging',
                    'Lasts 8-12 Days',
                    'Expert Arrangement'
                ]
            },
            {
                id: '4',
                title: 'Seasonal Garden Medley',
                price: '$75.99',
                image: 'https://images.unsplash.com/photo-1642728265490-2ea6c3320880?ixlib=rb-4.1.0&auto=format&fit=crop&w=500&q=80',
                category: 'mixed',
                occasion: 'all',
                rating: 4.5,
                description: 'A beautiful mix of seasonal flowers that brings the garden indoors. Fresh and vibrant colors.',
                features: [
                    'Mixed Seasonal Flowers',
                    'Natural Arrangement',
                    'Eco-friendly Wrap',
                    'Lasts 6-9 Days',
                    'Local Sourced'
                ]
            },
            {
                id: '5',
                title: 'Dutch Tulip Paradise',
                price: '$69.99',
                image: 'https://images.unsplash.com/photo-1561181226-e8a7edd504c6?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                category: 'tulips',
                occasion: 'anniversary',
                rating: 4.3,
                description: 'Vibrant Dutch tulips in multiple colors. A symbol of perfect love and springtime joy.',
                features: [
                    '15 Fresh Tulips',
                    'pink Colors',
                    'Modern Arrangement',
                    'Lasts 5-7 Days',
                    'Import Quality'
                ]
            },
            {
                id: '6',
                title: 'Royal Orchid Elegance',
                price: '$120.99',
                image: 'https://images.unsplash.com/photo-1562133558-4a3906179c67?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=735',
                category: 'orchids',
                occasion: 'anniversary',
                rating: 4.6,
                description: 'Exotic orchids that bring luxury and sophistication. Perfect for special occasions and gifts.',
                features: [
                    '3 Phalaenopsis Orchids',
                    'Glass Vase Included',
                    'Care Instructions',
                    'Lasts 2-3 Weeks',
                    'Premium Quality'
                ]
            },
            {
                id: '7',
                title: 'Pink Carnation Dream',
                price: '$55.99',
                image: 'https://images.unsplash.com/photo-1657194773759-15058c9423b4?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1074',
                category: 'carnations',
                occasion: 'birthday',
                rating: 4.1,
                description: 'Soft pink carnations that symbolize admiration and gratitude. Beautiful and long-lasting.',
                features: [
                    '20 Pink Carnations',
                    'Filler Flowers',
                    'Pretty Packaging',
                    'Lasts 10-14 Days',
                    'Budget Friendly'
                ]
            },
            {
                id: '8',
                title: 'Pink Peony Paradise',
                price: '$99.99',
                image: 'https://plus.unsplash.com/premium_photo-1664471481538-17c0f0d8847a?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=688',
                category: 'peonies',
                occasion: 'wedding',
                rating: 5.0,
                description: 'Luxurious pink peonies that represent prosperity and romance. A truly special bouquet.',
                features: [
                    '8 Pink Peonies',
                    'Seasonal Greens',
                    'Luxury Wrapping',
                    'Lasts 5-7 Days',
                    'Limited Availability'
                ]
            },
            {
                id: '9',
                title: 'Fresh Daisy Delight',
                price: '$45.99',
                image: 'https://plus.unsplash.com/premium_photo-1667867937010-77fd5161cf8d?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1173',
                category: 'daisies',
                occasion: 'get-well',
                rating: 4.0,
                description: 'Cheerful daisies that bring happiness and positivity. Perfect for cheering someone up.',
                features: [
                    '25 Fresh Daisies',
                    'white colors',
                    'Simple Arrangement',
                    'Lasts 7-10 Days',
                    'Bright & Cheerful'
                ]
            },
            {
                id: '10',
                title: 'Blue Hydrangea Heaven',
                price: '$79.99',
                image: 'https://images.unsplash.com/photo-1549100789-756142409c2e?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1171',
                category: 'hydrangeas',
                occasion: 'anniversary',
                rating: 4.5,
                description: 'Beautiful blue hydrangeas that symbolize gratitude and heartfelt emotion. Stunning and voluminous.',
                features: [
                    '3 Blue Hydrangeas',
                    'Complementary Greens',
                    'Full Arrangement',
                    'Lasts 6-8 Days',
                    'Statement Piece'
                ]
            },
            {
                id: '11',
                title: 'Lavender Fields Bouquet',
                price: '$68.99',
                image: 'https://images.unsplash.com/photo-1565011523534-747a8601f10a?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                category: 'lavender',
                occasion: 'get-well',
                rating: 4.2,
                description: 'Fragrant lavender that promotes relaxation and peace. Beautiful purple hues and calming scent.',
                features: [
                    'Lavender Bunches',
                    'Eucalyptus Sprigs',
                    'Natural Look',
                    'Lasts 7-14 Days',
                    'Aromatherapy Benefits'
                ]
            },
            {
                id: '12',
                title: 'Purple Iris Majesty',
                price: '$72.99',
                image: 'https://images.unsplash.com/photo-1545587195-1e3e88335c39?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                category: 'iris',
                occasion: 'birthday',
                rating: 4.4,
                description: 'Majestic purple irises that symbolize wisdom and hope. Elegant and sophisticated.',
                features: [
                    '10 Purple Irises',
                    'Fern Leaves',
                    'Tall Arrangement',
                    'Lasts 4-6 Days',
                    'Unique Beauty'
                ]
            },
            {
                id: '13',
                title: 'Romantic Red Roses',
                price: '$125.99',
                image: 'https://images.unsplash.com/photo-1503652601-557d07733ddc?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                category: 'roses',
                occasion: 'anniversary',
                rating: 4.9,
                description: 'The ultimate romantic gesture with two dozen premium red roses. Perfect for expressing deep love.',
                features: [
                    '24  Pink Red Roses',
                    'Premium Packaging',
                    'Chocolate Included',
                    'Lasts 10-12 Days',
                    'Romantic Card'
                ]
            },
            {
                id: '14',
                title: 'Happy Birthday Bouquet',
                price: '$85.99',
                image: 'https://plus.unsplash.com/premium_photo-1677005708723-c0dabb815e4b?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym91cXVldHxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600',
                category: 'mixed',
                occasion: 'birthday',
                rating: 4.6,
                description: 'A vibrant mix of colorful flowers to celebrate birthdays in style. Bright and joyful.',
                features: [
                    'Mixed Colorful Flowers',
                    'Birthday Card Included',
                    'Festive Arrangement',
                    'Lasts 6-8 Days',
                    'Perfect for Celebrations'
                ]
            },
            {
                id: '15',
                title: 'Bridal White Collection',
                price: '$199.99',
                image: 'https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                category: 'mixed',
                occasion: 'wedding',
                rating: 5.0,
                description: 'An exquisite all-white bouquet perfect for brides and wedding celebrations. Elegant and timeless.',
                features: [
                    'Red Roses',
                    'Premium White Flowers',
                    'Bridal Packaging',
                    'Lasts 8-10 Days',
                    'Wedding Ready'
                ]
            },
            {
                id: '16',
                title: 'Cheerful Get Well Bouquet',
                price: '$65.99',
                image: 'https://images.unsplash.com/photo-1491147334573-44cbb4602074?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                category: 'mixed',
                occasion: 'get-well',
                rating: 4.3,
                description: 'Bright and cheerful flowers to lift spirits and wish a speedy recovery. Thoughtful and caring.',
                features: [
                    'Mixed Bright leaf',
                    'Get Well Card',
                    'Uplifting Colors',
                    'Lasts 7-9 Days',
                    'Healing Wishes'
                ]
            }
        ];

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            setupWishlist();
            setupCart();
            updateCartCount();
        });

        // Load products into grid
        function loadProducts() {
            const productsGrid = document.getElementById('productsGrid');
            productsGrid.innerHTML = '';

            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.setAttribute('data-id', product.id);
                
                productCard.innerHTML = `
                    <div class="product-image">
                        <img src="${product.image}" alt="${product.title}" onclick="openProductModal('${product.id}')">
                        <button class="wishlist-btn" data-id="${product.id}">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title" onclick="openProductModal('${product.id}')">${product.title}</h3>
                        <div class="product-price">${product.price}</div>
                        <div class="product-rating">
                            ${getStarRating(product.rating)} (${product.rating})
                        </div>
                        <button class="add-to-cart" data-id="${product.id}">
                            <i class="fas fa-shopping-bag"></i>
                            Add to Cart
                        </button>
                    </div>
                `;
                productsGrid.appendChild(productCard);
            });

            // Re-attach wishlist event listeners
            setupWishlist();
            setupCart();
        }

        // Setup wishlist functionality
        function setupWishlist() {
            let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            updateWishlistCount();
            
            const wishlistButtons = document.querySelectorAll('.wishlist-btn');
            wishlistButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const productId = this.getAttribute('data-id');
                    const product = products.find(p => p.id === productId);
                    
                    const existingItem = wishlist.find(item => item.id === productId);
                    
                    if (existingItem) {
                        wishlist = wishlist.filter(item => item.id !== productId);
                        this.innerHTML = '<i class="far fa-heart"></i>';
                        this.classList.remove('active');
                    } else {
                        wishlist.push({
                            id: product.id,
                            title: product.title,
                            price: product.price,
                            image: product.image
                        });
                        this.innerHTML = '<i class="fas fa-heart"></i>';
                        this.classList.add('active');
                    }
                    
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    updateWishlistCount();
                });
                
                const productId = button.getAttribute('data-id');
                const existingItem = wishlist.find(item => item.id === productId);
                if (existingItem) {
                    button.innerHTML = '<i class="fas fa-heart"></i>';
                    button.classList.add('active');
                }
            });
        }

        // Setup cart functionality - YEH ADD KIYA HAI
        function setupCart() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const productId = this.getAttribute('data-id');
                    const product = products.find(p => p.id === productId);
                    
                    // Check if product is already in cart
                    const existingItem = cart.find(item => item.id === productId);
                    
                    if (existingItem) {
                        // Increase quantity if already in cart
                        existingItem.quantity += 1;
                    } else {
                        // Add new item to cart
                        cart.push({
                            id: product.id,
                            title: product.title,
                            price: product.price,
                            image: product.image,
                            quantity: 1
                        });
                    }
                    
                    // Update localStorage and count
                    localStorage.setItem('cart', JSON.stringify(cart));
                    updateCartCount();
                    
                    // Show success message
                    showNotification('Product added to cart!');
                    
                    // Add animation effect
                    const originalHTML = this.innerHTML;
                    const originalBg = this.style.backgroundColor;
                    
                    this.style.backgroundColor = '#4caf50';
                    this.innerHTML = '<i class="fas fa-check"></i> Added!';
                    
                    setTimeout(() => {
                        this.style.backgroundColor = originalBg;
                        this.innerHTML = originalHTML;
                    }, 2000);
                });
            });
        }

        // Update wishlist count in header
        function updateWishlistCount() {
            const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            const wishlistCount = document.querySelector('.wishlist-count');
            if (wishlistCount) {
                wishlistCount.textContent = wishlist.length;
            }
        }

        // Update cart count in header - YEH ADD KIYA HAI
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
                cartCount.textContent = totalItems;
            }
        }

        // Show notification - YEH ADD KIYA HAI
        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Remove notification after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Generate star rating HTML
        function getStarRating(rating) {
            let stars = '';
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 !== 0;
            
            for (let i = 0; i < fullStars; i++) {
                stars += '<i class="fas fa-star"></i>';
            }
            
            if (hasHalfStar) {
                stars += '<i class="fas fa-star-half-alt"></i>';
            }
            
            const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
            for (let i = 0; i < emptyStars; i++) {
                stars += '<i class="far fa-star"></i>';
            }
            
            return stars;
        }

        // Open product modal
        window.openProductModal = function(productId) {
            const product = products.find(p => p.id === productId);
            const modal = document.getElementById('productModal');
            const modalContent = document.getElementById('modalContent');
            const modalWishlistBtn = document.getElementById('modalWishlistBtn');
            
            // Update modal wishlist button state
            const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            const isInWishlist = wishlist.find(item => item.id === productId);
            
            if (isInWishlist) {
                modalWishlistBtn.innerHTML = '<i class="fas fa-heart"></i>';
                modalWishlistBtn.classList.add('active');
            } else {
                modalWishlistBtn.innerHTML = '<i class="far fa-heart"></i>';
                modalWishlistBtn.classList.remove('active');
            }
            
            // Set current product for wishlist button
            modalWishlistBtn.setAttribute('data-current-product', productId);
            
            modalContent.innerHTML = `
                <div class="product-gallery">
                    <img src="${product.image}" alt="${product.title}">
                </div>
                <div class="product-info">
                    <h1>${product.title}</h1>
                    <div class="product-price">${product.price}</div>
                    <div class="product-rating">
                        ${getStarRating(product.rating)} (${product.rating})
                    </div>
                    <p class="product-description">${product.description}</p>
                    
                    <div class="product-features">
                        <h4>Features:</h4>
                        <ul class="feature-list">
                            ${product.features.map(feature => `<li><i class="fas fa-check"></i>${feature}</li>`).join('')}
                        </ul>
                    </div>
                    
                    <button class="add-to-cart" data-id="${product.id}">
                        <i class="fas fa-shopping-bag"></i>
                        Add to Cart
                    </button>
                </div>
            `;
            
            modal.style.display = 'flex';

            // Re-attach cart event listener for modal button
            const modalCartBtn = modalContent.querySelector('.add-to-cart');
            modalCartBtn.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const product = products.find(p => p.id === productId);
                
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const existingItem = cart.find(item => item.id === productId);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id: product.id,
                        title: product.title,
                        price: product.price,
                        image: product.image,
                        quantity: 1
                    });
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();
                                showNotification('Product added to cart!');
                
                // Add animation effect
                const originalHTML = this.innerHTML;
                const originalBg = this.style.backgroundColor;
                
                this.style.backgroundColor = '#4caf50';
                this.innerHTML = '<i class="fas fa-check"></i> Added!';
                
                setTimeout(() => {
                    this.style.backgroundColor = originalBg;
                    this.innerHTML = originalHTML;
                }, 2000);
            });
        }

        // Close modal
        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('productModal').style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Modal wishlist button functionality
        document.getElementById('modalWishlistBtn').addEventListener('click', function() {
            const productId = this.getAttribute('data-current-product');
            if (productId) {
                const wishlistBtn = document.querySelector(`.wishlist-btn[data-id="${productId}"]`);
                if (wishlistBtn) {
                    wishlistBtn.click();
                    
                    // Update modal button state
                    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
                    const isInWishlist = wishlist.find(item => item.id === productId);
                    
                    if (isInWishlist) {
                        this.innerHTML = '<i class="fas fa-heart"></i>';
                        this.classList.add('active');
                    } else {
                        this.innerHTML = '<i class="far fa-heart"></i>';
                        this.classList.remove('active');
                    }
                }
            }
        });
    </script>
</body>
</html>