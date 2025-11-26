
        // Cart and Wishlist functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize from localStorage or create empty arrays
            let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            updateWishlistCount();
            updateCartCount();
            
            // Wishlist functionality
            const wishlistButtons = document.querySelectorAll('.wishlist-btn');
            wishlistButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    const productCard = this.closest('.product-card');
                    const productTitle = productCard.querySelector('.product-title').textContent;
                    const productPrice = productCard.querySelector('.product-price').textContent;
                    const productImage = productCard.querySelector('img').src;
                    
                    // Check if product is already in wishlist
                    const existingItem = wishlist.find(item => item.id === productId);
                    
                    if (existingItem) {
                        // Remove from wishlist
                        wishlist = wishlist.filter(item => item.id !== productId);
                        this.innerHTML = '<i class="far fa-heart"></i>';
                        this.classList.remove('active');
                    } else {
                        // Add to wishlist
                        wishlist.push({
                            id: productId,
                            title: productTitle,
                            price: productPrice,
                            image: productImage
                        });
                        this.innerHTML = '<i class="fas fa-heart"></i>';
                        this.classList.add('active');
                    }
                    
                    // Update localStorage and count
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    updateWishlistCount();
                });
                
                // Check if product is already in wishlist on page load
                const productId = button.getAttribute('data-id');
                const existingItem = wishlist.find(item => item.id === productId);
                if (existingItem) {
                    button.innerHTML = '<i class="fas fa-heart"></i>';
                    button.classList.add('active');
                }
            });
            
            // Add to Cart functionality - YEH ADD KIYA HAI
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productCard = this.closest('.product-card');
                    const productId = productCard.getAttribute('data-id');
                    const productTitle = productCard.querySelector('.product-title').textContent;
                    const productPrice = productCard.querySelector('.product-price').textContent;
                    const productImage = productCard.querySelector('img').src;
                    
                    // Check if product is already in cart
                    const existingItem = cart.find(item => item.id === productId);
                    
                    if (existingItem) {
                        // Increase quantity if already in cart
                        existingItem.quantity += 1;
                    } else {
                        // Add new item to cart
                        cart.push({
                            id: productId,
                            title: productTitle,
                            price: productPrice,
                            image: productImage,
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
            
            function updateWishlistCount() {
                const wishlistCount = document.querySelector('.wishlist-count');
                if (wishlistCount) {
                    wishlistCount.textContent = wishlist.length;
                }
            }
            
            function updateCartCount() {
                const cartCount = document.querySelector('.cart-count');
                if (cartCount) {
                    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
                    cartCount.textContent = totalItems;
                }
            }
            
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
        });
    