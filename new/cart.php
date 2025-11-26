<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - BloomScape</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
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

        /* Empty Cart Styles */
        .empty-cart {
            text-align: center;
            padding: 60px 40px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: fadeIn 0.6s ease;
        }

        .empty-cart i {
            font-size: 80px;
            color: var(--light-pink);
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        .empty-cart h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .empty-cart p {
            margin-bottom: 25px;
            color: #666;
            font-size: 16px;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

    <!-- Cart Content -->
    <main class="container">
        <h2 class="section-title">Your Flower Cart</h2>
        
        <!-- Cart Items Container -->
        <div class="cart-container" id="cartContainer">
            <div class="cart-items" id="cartItems">
                <!-- Cart items will be loaded dynamically -->
            </div>

            <div class="cart-summary" id="cartSummary">
                <!-- Cart summary will be loaded dynamically -->
            </div>
        </div>

        <!-- Empty Cart State -->
        <div class="empty-cart" id="emptyCart" style="display: none;">
            <i class="fas fa-shopping-bag"></i>
            <h3>Your cart is empty</h3>
            <p>Add some beautiful flowers to your cart</p>
            <a href="products.php" class="cta-button">Shop Now</a>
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

    <script>
        // Cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            renderCart();
            updateCartCount();
            updateWishlistCount();
        });

        function renderCart() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartItemsContainer = document.getElementById('cartItems');
            const cartSummary = document.getElementById('cartSummary');
            const emptyCart = document.getElementById('emptyCart');
            const cartContainer = document.getElementById('cartContainer');

            if (cart.length === 0) {
                // Show empty cart message
                emptyCart.style.display = 'block';
                cartContainer.style.display = 'none';
                return;
            }

            // Hide empty cart message
            emptyCart.style.display = 'none';
            cartContainer.style.display = 'grid';

            // Render cart items
            cartItemsContainer.innerHTML = '';
            
            cart.forEach((item, index) => {
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <img src="${item.image}" alt="${item.title}" class="cart-item-image">
                    <div class="cart-item-details">
                        <h3 class="cart-item-title">${item.title}</h3>
                        <div class="cart-item-price">${item.price}</div>
                        <div class="quantity-controls">
                            <button class="quantity-btn minus" data-index="${index}">-</button>
                            <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-index="${index}">
                            <button class="quantity-btn plus" data-index="${index}">+</button>
                        </div>
                        <button class="remove-item" data-index="${index}">
                            <i class="fas fa-trash"></i> Remove Item
                        </button>
                    </div>
                `;
                cartItemsContainer.appendChild(cartItem);
            });

            // Update cart summary
            updateCartSummary(cart);

            // Add event listeners
            addCartEventListeners();
        }

        function updateCartSummary(cart) {
            const cartSummary = document.getElementById('cartSummary');
            
            const subtotal = cart.reduce((total, item) => {
                const price = parseFloat(item.price.replace('$', ''));
                return total + (price * item.quantity);
            }, 0);

            const shipping = subtotal > 0 ? 15.00 : 0;
            const tax = subtotal * 0.1; // 10% tax
            const total = subtotal + shipping + tax;
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);

            cartSummary.innerHTML = `
                <h3 class="summary-title">Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal (${totalItems} ${totalItems === 1 ? 'item' : 'items'})</span>
                    <span>$${subtotal.toFixed(2)}</span>
                </div>
                <div class="summary-row">
                    <span>Delivery Charges</span>
                    <span>$${shipping.toFixed(2)}</span>
                </div>
                <div class="summary-row">
                    <span>Taxes</span>
                    <span>$${tax.toFixed(2)}</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total Amount</span>
                    <span>$${total.toFixed(2)}</span>
                </div>
                <button class="checkout-btn" id="checkoutBtn">
                    <i class="fas fa-lock"></i>
                    Proceed to Checkout
                </button>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="products.php" style="color: var(--primary); text-decoration: none; font-weight: 500;">Continue Shopping</a>
                </div>
            `;

            // Add checkout button event listener
            document.getElementById('checkoutBtn').addEventListener('click', function() {
                alert('Checkout functionality would be implemented here! Total: $' + total.toFixed(2));
            });
        }

        function addCartEventListeners() {
            // Quantity minus buttons - YEH FIX KIYA HAI
            document.querySelectorAll('.quantity-btn.minus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    
                    if (cart[index].quantity > 1) {
                        // Decrease quantity if more than 1
                        cart[index].quantity--;
                    } else {
                        // Remove item if quantity is 1
                        cart.splice(index, 1);
                    }
                    updateCart(cart);
                });
            });

            // Quantity plus buttons
            document.querySelectorAll('.quantity-btn.plus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    
                    cart[index].quantity++;
                    updateCart(cart);
                });
            });

            // Quantity inputs
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    const newQuantity = parseInt(this.value);
                    
                    if (newQuantity > 0) {
                        cart[index].quantity = newQuantity;
                        updateCart(cart);
                    } else {
                        // If quantity is 0 or negative, remove item
                        cart.splice(index, 1);
                        updateCart(cart);
                    }
                });

                // Prevent negative values
                input.addEventListener('input', function() {
                    if (this.value < 1) {
                        this.value = 1;
                    }
                });
            });

            // Remove buttons
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    
                    // Remove item from cart
                    cart.splice(index, 1);
                    updateCart(cart);
                });
            });
        }

        function updateCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
            updateCartCount();
        }

        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
                cartCount.textContent = totalItems;
            }
        }

        function updateWishlistCount() {
            const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            const wishlistCount = document.querySelector('.wishlist-count');
            if (wishlistCount) {
                wishlistCount.textContent = wishlist.length;
            }
        }
    </script>
</body>
</html>