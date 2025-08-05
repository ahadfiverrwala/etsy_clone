// Main JavaScript for EtsyClone

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initSearch();
    initDealsTimer();
    initDealsNavigation();
    initSmoothScrolling();
    initAnimations();
    initMobileMenu();
    initEmailSubscription();
    updateCartCount();
});

// Search functionality
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.querySelector('.search-btn');

    if (searchInput && searchBtn) {
        // Search on button click
        searchBtn.addEventListener('click', function() {
            performSearch();
        });

        // Search on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });

        // Live search suggestions (optional)
        searchInput.addEventListener('input', function() {
            // Add debounced search suggestions here if needed
        });
    }
}

function performSearch() {
    const searchInput = document.getElementById('searchInput');
    const query = searchInput.value.trim();
    
    if (query) {
        window.location.href = `search.php?q=${encodeURIComponent(query)}`;
    }
}

// Deals timer functionality
function initDealsTimer() {
    const timerElement = document.getElementById('dealsTimer');
    
    if (timerElement) {
        // Set initial time (4 hours, 58 minutes, 18 seconds)
        let hours = 4;
        let minutes = 58;
        let seconds = 18;
        
        function updateTimer() {
            if (seconds > 0) {
                seconds--;
            } else if (minutes > 0) {
                minutes--;
                seconds = 59;
            } else if (hours > 0) {
                hours--;
                minutes = 59;
                seconds = 59;
            } else {
                // Timer finished, refresh deals
                location.reload();
                return;
            }
            
            // Format time
            const formattedTime = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            timerElement.textContent = formattedTime;
        }
        
        // Update timer every second
        setInterval(updateTimer, 1000);
        updateTimer(); // Initial call
    }
}

// Deals navigation
function initDealsNavigation() {
    const dealsScroll = document.getElementById('dealsScroll');
    const prevBtn = document.getElementById('dealsPrev');
    const nextBtn = document.getElementById('dealsNext');
    
    if (dealsScroll && prevBtn && nextBtn) {
        const scrollAmount = 220; // Width of one card + gap
        
        prevBtn.addEventListener('click', function() {
            dealsScroll.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });
        
        nextBtn.addEventListener('click', function() {
            dealsScroll.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
        
        // Show/hide navigation buttons based on scroll position
        dealsScroll.addEventListener('scroll', function() {
            const isAtStart = dealsScroll.scrollLeft === 0;
            const isAtEnd = dealsScroll.scrollLeft + dealsScroll.clientWidth >= dealsScroll.scrollWidth;
            
            prevBtn.style.opacity = isAtStart ? '0.5' : '1';
            nextBtn.style.opacity = isAtEnd ? '0.5' : '1';
        });
    }
}

// Smooth scrolling for anchor links
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Animation on scroll
function initAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animatedElements = document.querySelectorAll('.interest-card, .summer-card, .gift-card, .category-card, .deal-card, .school-card, .save-card');
    animatedElements.forEach(el => observer.observe(el));
}

// Mobile menu functionality
function initMobileMenu() {
    const categoriesBtn = document.querySelector('.categories-btn');
    const categoriesDropdown = document.querySelector('.categories-dropdown');
    
    if (categoriesBtn && categoriesDropdown) {
        // For mobile, use click instead of hover
        if (window.innerWidth <= 768) {
            categoriesBtn.addEventListener('click', function(e) {
                e.preventDefault();
                categoriesDropdown.style.display = categoriesDropdown.style.display === 'block' ? 'none' : 'block';
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!categoriesBtn.contains(e.target) && !categoriesDropdown.contains(e.target)) {
                    categoriesDropdown.style.display = 'none';
                }
            });
        }
    }
}

// Email subscription
function initEmailSubscription() {
    const emailInput = document.getElementById('emailInput');
    const subscribeBtn = document.querySelector('.subscribe-btn');
    
    if (emailInput && subscribeBtn) {
        subscribeBtn.addEventListener('click', function() {
            const email = emailInput.value.trim();
            
            if (validateEmail(email)) {
                // Show success message
                showNotification('Thank you for subscribing!', 'success');
                emailInput.value = '';
            } else {
                showNotification('Please enter a valid email address.', 'error');
            }
        });
        
        emailInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                subscribeBtn.click();
            }
        });
    }
}

// Email validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Notification system
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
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
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Update cart count
function updateCartCount() {
    const cartCountElement = document.getElementById('cartCount');
    
    if (cartCountElement) {
        // Get cart count from localStorage or make AJAX request
        const cartCount = localStorage.getItem('cartCount') || 0;
        cartCountElement.textContent = cartCount;
        
        // Show/hide cart count badge
        if (cartCount > 0) {
            cartCountElement.style.display = 'block';
        } else {
            cartCountElement.style.display = 'none';
        }
    }
}

// Add to cart functionality
function addToCart(productId, quantity = 1) {
    // Show loading state
    const addToCartBtn = event.target;
    const originalText = addToCartBtn.textContent;
    addToCartBtn.textContent = 'Adding...';
    addToCartBtn.disabled = true;
    
    // Make AJAX request to add to cart
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count
            const currentCount = parseInt(localStorage.getItem('cartCount') || 0);
            localStorage.setItem('cartCount', currentCount + quantity);
            updateCartCount();
            
            // Show success message
            showNotification('Item added to cart!', 'success');
        } else {
            showNotification(data.message || 'Failed to add item to cart.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        // Reset button state
        addToCartBtn.textContent = originalText;
        addToCartBtn.disabled = false;
    });
}

// Add to wishlist functionality
function addToWishlist(productId) {
    const wishlistBtn = event.target;
    const isInWishlist = wishlistBtn.classList.contains('in-wishlist');
    
    fetch('ajax/toggle_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            action: isInWishlist ? 'remove' : 'add'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (isInWishlist) {
                wishlistBtn.classList.remove('in-wishlist');
                wishlistBtn.innerHTML = '<i class="far fa-heart"></i>';
                showNotification('Removed from wishlist', 'info');
            } else {
                wishlistBtn.classList.add('in-wishlist');
                wishlistBtn.innerHTML = '<i class="fas fa-heart"></i>';
                showNotification('Added to wishlist!', 'success');
            }
        } else {
            showNotification(data.message || 'Failed to update wishlist.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    });
}

// Lazy loading for images
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Handle window resize
window.addEventListener('resize', function() {
    // Reinitialize mobile menu on resize
    initMobileMenu();
});

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        margin-left: 10px;
        opacity: 0.7;
    }
    
    .notification-close:hover {
        opacity: 1;
    }
    
    .lazy {
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .lazy.loaded {
        opacity: 1;
    }
`;
document.head.appendChild(style);

// Initialize lazy loading
initLazyLoading(); 