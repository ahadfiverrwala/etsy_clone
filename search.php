<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$search_query = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$price_min = isset($_GET['price_min']) ? (float)$_GET['price_min'] : 0;
$price_max = isset($_GET['price_max']) ? (float)$_GET['price_max'] : 1000;
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'relevance';

$products = [];
$total_results = 0;

if (!empty($search_query)) {
    // Build search query with filters
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'active' AND (p.name LIKE ? OR p.description LIKE ?)";
    $params = ["%$search_query%", "%$search_query%"];
    
    // Add category filter
    if ($category_filter > 0) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_filter;
    }
    
    // Add price filter
    $sql .= " AND p.price BETWEEN ? AND ?";
    $params[] = $price_min;
    $params[] = $price_max;
    
    // Add sorting
    switch ($sort_by) {
        case 'price_low':
            $sql .= " ORDER BY p.price ASC";
            break;
        case 'price_high':
            $sql .= " ORDER BY p.price DESC";
            break;
        case 'newest':
            $sql .= " ORDER BY p.created_at DESC";
            break;
        case 'rating':
            $sql .= " ORDER BY p.rating DESC";
            break;
        default:
            $sql .= " ORDER BY p.featured DESC, p.views DESC";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_results = count($products);
}

$categories = getCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - EtsyClone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .search-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .search-header {
            margin-bottom: 30px;
        }
        
        .search-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }
        
        .search-results-count {
            color: #666;
            font-size: 16px;
        }
        
        .search-content {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
        }
        
        .filters-sidebar {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 24px;
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .filter-section {
            margin-bottom: 24px;
        }
        
        .filter-section:last-child {
            margin-bottom: 0;
        }
        
        .filter-title {
            font-size: 16px;
            font-weight: 600;
            color: #222;
            margin-bottom: 12px;
        }
        
        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .filter-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-option input[type="checkbox"] {
            margin: 0;
        }
        
        .filter-option label {
            font-size: 14px;
            color: #666;
            cursor: pointer;
        }
        
        .price-range {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        .price-range input {
            width: 80px;
            padding: 8px;
            border: 1px solid #e1e3df;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .sort-select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e1e3df;
            border-radius: 6px;
            font-size: 14px;
            background: #fff;
        }
        
        .apply-filters {
            width: 100%;
            background: #222;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .apply-filters:hover {
            background: #000;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .product-card:hover {
            transform: translateY(-4px);
        }
        
        .product-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #d4e9d7;
            color: #222;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .product-info {
            padding: 16px;
        }
        
        .product-category {
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
        }
        
        .product-name {
            font-size: 16px;
            font-weight: 600;
            color: #222;
            margin-bottom: 8px;
            line-height: 1.4;
        }
        
        .product-price {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .current-price {
            font-size: 18px;
            font-weight: 700;
            color: #222;
        }
        
        .original-price {
            font-size: 14px;
            color: #666;
            text-decoration: line-through;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 12px;
            font-size: 12px;
            color: #666;
        }
        
        .product-rating i {
            color: #fbb040;
        }
        
        .add-to-cart-btn {
            width: 100%;
            background: #222;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .add-to-cart-btn:hover {
            background: #000;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            grid-column: 1 / -1;
        }
        
        .no-results i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .no-results h2 {
            font-size: 24px;
            font-weight: 600;
            color: #222;
            margin-bottom: 12px;
        }
        
        .no-results p {
            font-size: 16px;
            color: #666;
            margin-bottom: 24px;
        }
        
        .search-suggestions {
            margin-top: 20px;
        }
        
        .suggestion-title {
            font-size: 16px;
            font-weight: 600;
            color: #222;
            margin-bottom: 12px;
        }
        
        .suggestion-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .suggestion-tag {
            background: #f5f5f5;
            color: #222;
            padding: 6px 12px;
            border-radius: 16px;
            font-size: 12px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        
        .suggestion-tag:hover {
            background: #e5e5e5;
        }
        
        @media (max-width: 768px) {
            .search-content {
                grid-template-columns: 1fr;
            }
            
            .filters-sidebar {
                position: static;
                margin-bottom: 20px;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="header-left">
                <div class="logo">
                    <a href="index.php">
                        <img src="assets/images/logo.png" alt="EtsyClone" class="logo-img">
                    </a>
                </div>
            </div>
            
            <div class="search-container">
                <div class="search-box">
                    <input type="text" placeholder="Search for anything" id="searchInput" value="<?= htmlspecialchars($search_query) ?>">
                    <button class="search-btn" onclick="performSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <div class="header-right">
                <div class="user-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="profile.php" class="user-link">Profile</a>
                        <a href="logout.php" class="user-link">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="user-link">Sign in</a>
                    <?php endif; ?>
                    <a href="wishlist.php" class="icon-link">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="cart.php" class="icon-link cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="search-container">
        <div class="search-header">
            <h1>Search Results</h1>
            <?php if (!empty($search_query)): ?>
                <p class="search-results-count">
                    <?= $total_results ?> result<?= $total_results !== 1 ? 's' : '' ?> for "<?= htmlspecialchars($search_query) ?>"
                </p>
            <?php endif; ?>
        </div>
        
        <div class="search-content">
            <div class="filters-sidebar">
                <form id="filterForm">
                    <div class="filter-section">
                        <h3 class="filter-title">Categories</h3>
                        <div class="filter-options">
                            <div class="filter-option">
                                <input type="radio" id="cat_all" name="category" value="0" <?= $category_filter == 0 ? 'checked' : '' ?>>
                                <label for="cat_all">All Categories</label>
                            </div>
                            <?php foreach ($categories as $category): ?>
                            <div class="filter-option">
                                <input type="radio" id="cat_<?= $category['id'] ?>" name="category" value="<?= $category['id'] ?>" <?= $category_filter == $category['id'] ? 'checked' : '' ?>>
                                <label for="cat_<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <h3 class="filter-title">Price Range</h3>
                        <div class="price-range">
                            <input type="number" name="price_min" placeholder="Min" value="<?= $price_min ?>" min="0" step="0.01">
                            <span>-</span>
                            <input type="number" name="price_max" placeholder="Max" value="<?= $price_max ?>" min="0" step="0.01">
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <h3 class="filter-title">Sort By</h3>
                        <select name="sort" class="sort-select">
                            <option value="relevance" <?= $sort_by == 'relevance' ? 'selected' : '' ?>>Relevance</option>
                            <option value="price_low" <?= $sort_by == 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort_by == 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="newest" <?= $sort_by == 'newest' ? 'selected' : '' ?>>Newest</option>
                            <option value="rating" <?= $sort_by == 'rating' ? 'selected' : '' ?>>Highest Rated</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="apply-filters">Apply Filters</button>
                </form>
            </div>
            
            <div class="products-section">
                <?php if (empty($search_query)): ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h2>Start your search</h2>
                        <p>Enter a search term to find products</p>
                    </div>
                <?php elseif (empty($products)): ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h2>No results found</h2>
                        <p>Try adjusting your search terms or filters</p>
                        
                        <div class="search-suggestions">
                            <h3 class="suggestion-title">Popular searches:</h3>
                            <div class="suggestion-tags">
                                <a href="search.php?q=handmade" class="suggestion-tag">Handmade</a>
                                <a href="search.php?q=jewelry" class="suggestion-tag">Jewelry</a>
                                <a href="search.php?q=home+decor" class="suggestion-tag">Home Decor</a>
                                <a href="search.php?q=clothing" class="suggestion-tag">Clothing</a>
                                <a href="search.php?q=digital" class="suggestion-tag">Digital Products</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <?php 
                            $current_price = $product['discount'] > 0 ? 
                                $product['price'] * (1 - $product['discount'] / 100) : $product['price'];
                            ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="assets/images/products/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                    <?php if ($product['discount'] > 0): ?>
                                        <div class="product-badge"><?= $product['discount'] ?>% off</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <div class="product-category"><?= htmlspecialchars($product['category_name']) ?></div>
                                    <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                                    <div class="product-price">
                                        <?php if ($product['discount'] > 0): ?>
                                            <span class="original-price">$<?= number_format($product['price'], 2) ?></span>
                                        <?php endif; ?>
                                        <span class="current-price">$<?= number_format($current_price, 2) ?></span>
                                    </div>
                                    <div class="product-rating">
                                        <i class="fas fa-star"></i>
                                        <span><?= number_format($product['rating'], 1) ?></span>
                                        <span>(<?= $product['review_count'] ?>)</span>
                                    </div>
                                    <button class="add-to-cart-btn" 
                                            onclick="addToCart(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>', <?= $current_price ?>, '<?= $product['image'] ?>')">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
        
        function performSearch() {
            const query = document.getElementById('searchInput').value.trim();
            if (query) {
                window.location.href = `search.php?q=${encodeURIComponent(query)}`;
            }
        }
        
        // Filter form submission
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const params = new URLSearchParams();
            
            // Add search query
            const searchQuery = document.getElementById('searchInput').value.trim();
            if (searchQuery) {
                params.append('q', searchQuery);
            }
            
            // Add form data
            for (let [key, value] of formData.entries()) {
                if (value) {
                    params.append(key, value);
                }
            }
            
            window.location.href = `search.php?${params.toString()}`;
        });
        
        // Add to cart functionality
        function addToCart(productId, productName, productPrice, productImage) {
            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cart_count;
                        cartCountElement.style.display = data.cart_count > 0 ? 'block' : 'none';
                    }
                    
                    // Show success message
                    showNotification('Item added to cart!', 'success');
                } else {
                    showNotification(data.message || 'Failed to add item to cart.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            });
        }
        
        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <span class="notification-message">${message}</span>
                    <button class="notification-close">&times;</button>
                </div>
            `;
            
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
            
            document.body.appendChild(notification);
            
            const closeBtn = notification.querySelector('.notification-close');
            closeBtn.addEventListener('click', function() {
                notification.remove();
            });
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }
    </script>
</body>
</html> 