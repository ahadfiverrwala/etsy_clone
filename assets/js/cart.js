// Cart functionality for EtsyClone

class Cart {
    constructor() {
        this.items = this.loadCart();
        this.init();
    }

    init() {
        this.updateCartDisplay();
        this.bindEvents();
    }

    // Load cart from localStorage
    loadCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    // Save cart to localStorage
    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.items));
        this.updateCartCount();
    }

    // Add item to cart
    addItem(productId, name, price, image, quantity = 1) {
        const existingItem = this.items.find(item => item.productId === productId);
        
        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            this.items.push({
                productId,
                name,
                price,
                image,
                quantity
            });
        }
        
        this.saveCart();
        this.updateCartDisplay();
        this.showNotification('Item added to cart!', 'success');
    }

    // Remove item from cart
    removeItem(productId) {
        this.items = this.items.filter(item => item.productId !== productId);
        this.saveCart();
        this.updateCartDisplay();
        this.showNotification('Item removed from cart', 'info');
    }

    // Update item quantity
    updateQuantity(productId, quantity) {
        const item = this.items.find(item => item.productId === productId);
        
        if (item) {
            if (quantity <= 0) {
                this.removeItem(productId);
            } else {
                item.quantity = quantity;
                this.saveCart();
                this.updateCartDisplay();
            }
        }
    }

    // Get cart total
    getTotal() {
        return this.items.reduce((total, item) => {
            return total + (item.price * item.quantity);
        }, 0);
    }

    // Get cart count
    getCount() {
        return this.items.reduce((count, item) => {
            return count + item.quantity;
        }, 0);
    }

    // Update cart count in header
    updateCartCount() {
        const cartCountElement = document.getElementById('cartCount');
        if (cartCountElement) {
            const count = this.getCount();
            cartCountElement.textContent = count;
            cartCountElement.style.display = count > 0 ? 'block' : 'none';
        }
    }

    // Update cart display
    updateCartDisplay() {
        const cartContainer = document.getElementById('cartItems');
        if (!cartContainer) return;

        if (this.items.length === 0) {
            cartContainer.innerHTML = `
                <div class="empty-cart">
                    <i class="fas fa-shopping-bag"></i>
                    <p>Your cart is empty</p>
                    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            `;
            return;
        }

        let cartHTML = '';
        this.items.forEach(item => {
            cartHTML += `
                <div class="cart-item" data-product-id="${item.productId}">
                    <div class="cart-item-image">
                        <img src="assets/images/products/${item.image}" alt="${item.name}">
                    </div>
                    <div class="cart-item-details">
                        <h4>${item.name}</h4>
                        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn minus" onclick="cart.updateQuantity('${item.productId}', ${item.quantity - 1})">-</button>
                            <span class="quantity">${item.quantity}</span>
                            <button class="quantity-btn plus" onclick="cart.updateQuantity('${item.productId}', ${item.quantity + 1})">+</button>
                        </div>
                    </div>
                    <div class="cart-item-actions">
                        <button class="remove-btn" onclick="cart.removeItem('${item.productId}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        cartHTML += `
            <div class="cart-summary">
                <div class="cart-total">
                    <span>Total:</span>
                    <span class="total-amount">$${this.getTotal().toFixed(2)}</span>
                </div>
                <button class="checkout-btn" onclick="cart.checkout()">Proceed to Checkout</button>
            </div>
        `;

        cartContainer.innerHTML = cartHTML;
    }

    // Bind cart events
    bindEvents() {
        // Add to cart buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('add-to-cart')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                const productName = e.target.dataset.productName;
                const productPrice = parseFloat(e.target.dataset.productPrice);
                const productImage = e.target.dataset.productImage;
                
                this.addItem(productId, productName, productPrice, productImage);
            }
        });

        // Quantity buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('quantity-btn')) {
                e.preventDefault();
                const productId = e.target.closest('.cart-item').dataset.productId;
                const currentQuantity = parseInt(e.target.parentElement.querySelector('.quantity').textContent);
                
                if (e.target.classList.contains('minus')) {
                    this.updateQuantity(productId, currentQuantity - 1);
                } else if (e.target.classList.contains('plus')) {
                    this.updateQuantity(productId, currentQuantity + 1);
                }
            }
        });

        // Remove buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-btn') || e.target.closest('.remove-btn')) {
                e.preventDefault();
                const productId = e.target.closest('.cart-item').dataset.productId;
                this.removeItem(productId);
            }
        });
    }

    // Checkout process
    checkout() {
        if (this.items.length === 0) {
            this.showNotification('Your cart is empty', 'error');
            return;
        }

        // Check if user is logged in
        const isLoggedIn = document.body.classList.contains('logged-in') || 
                          document.querySelector('.user-link[href="profile.php"]');
        
        if (!isLoggedIn) {
            window.location.href = 'login.php?redirect=checkout.php';
            return;
        }

        // Proceed to checkout
        window.location.href = 'checkout.php';
    }

    // Show notification
    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-message">${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `;
        
        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#d4e9d7' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
            color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
            padding: 16px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            max-width: 300px;
            animation: slideInRight 0.3s ease-out;
        `;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Close button functionality
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', function() {
            notification.remove();
        });
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }

    // Clear cart
    clearCart() {
        this.items = [];
        this.saveCart();
        this.updateCartDisplay();
        this.showNotification('Cart cleared', 'info');
    }

    // Sync with server cart
    syncWithServer() {
        if (this.items.length === 0) return;

        fetch('ajax/sync_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                items: this.items
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Cart synced with server');
            }
        })
        .catch(error => {
            console.error('Error syncing cart:', error);
        });
    }
}

// Initialize cart when DOM is loaded
let cart;
document.addEventListener('DOMContentLoaded', function() {
    cart = new Cart();
    
    // Sync cart with server on page load
    if (document.body.classList.contains('logged-in')) {
        cart.syncWithServer();
    }
});

// Cart page specific functionality
if (window.location.pathname.includes('cart.php')) {
    document.addEventListener('DOMContentLoaded', function() {
        // Add cart page specific styles
        const cartStyles = `
            .cart-container {
                max-width: 800px;
                margin: 40px auto;
                padding: 0 20px;
            }
            
            .cart-header {
                text-align: center;
                margin-bottom: 40px;
            }
            
            .cart-header h1 {
                font-size: 32px;
                font-weight: 700;
                color: #222;
                margin-bottom: 8px;
            }
            
            .cart-item {
                display: flex;
                align-items: center;
                padding: 20px;
                border: 1px solid #e1e3df;
                border-radius: 8px;
                margin-bottom: 16px;
                background: #fff;
            }
            
            .cart-item-image {
                width: 80px;
                height: 80px;
                margin-right: 20px;
            }
            
            .cart-item-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 4px;
            }
            
            .cart-item-details {
                flex: 1;
            }
            
            .cart-item-details h4 {
                font-size: 16px;
                font-weight: 600;
                margin-bottom: 8px;
                color: #222;
            }
            
            .cart-item-price {
                font-size: 18px;
                font-weight: 700;
                color: #222;
                margin-bottom: 12px;
            }
            
            .cart-item-quantity {
                display: flex;
                align-items: center;
                gap: 12px;
            }
            
            .quantity-btn {
                background: #f5f5f5;
                border: 1px solid #e1e3df;
                width: 32px;
                height: 32px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 16px;
                font-weight: 600;
                transition: background-color 0.2s;
            }
            
            .quantity-btn:hover {
                background: #e5e5e5;
            }
            
            .quantity {
                font-size: 16px;
                font-weight: 600;
                min-width: 20px;
                text-align: center;
            }
            
            .cart-item-actions {
                margin-left: 20px;
            }
            
            .remove-btn {
                background: #f8d7da;
                color: #721c24;
                border: none;
                padding: 8px 12px;
                border-radius: 4px;
                cursor: pointer;
                transition: background-color 0.2s;
            }
            
            .remove-btn:hover {
                background: #f5c6cb;
            }
            
            .cart-summary {
                background: #f8f9fa;
                padding: 24px;
                border-radius: 8px;
                margin-top: 24px;
            }
            
            .cart-total {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 20px;
                font-weight: 700;
                margin-bottom: 20px;
                color: #222;
            }
            
            .checkout-btn {
                width: 100%;
                background: #222;
                color: #fff;
                border: none;
                padding: 16px;
                font-size: 16px;
                font-weight: 600;
                border-radius: 8px;
                cursor: pointer;
                transition: background-color 0.2s;
            }
            
            .checkout-btn:hover {
                background: #000;
            }
            
            .empty-cart {
                text-align: center;
                padding: 60px 20px;
            }
            
            .empty-cart i {
                font-size: 64px;
                color: #ccc;
                margin-bottom: 20px;
            }
            
            .empty-cart p {
                font-size: 18px;
                color: #666;
                margin-bottom: 24px;
            }
        `;
        
        const style = document.createElement('style');
        style.textContent = cartStyles;
        document.head.appendChild(style);
    });
} 