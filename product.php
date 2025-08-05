<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    header('Location: index.php');
    exit();
}

// Get product details
$product = getProductById($conn, $product_id);

if (!$product) {
    header('Location: index.php');
    exit();
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = 'Please login to add items to cart.';
    } else {
        $quantity = (int)$_POST['quantity'];
        if ($quantity > 0 && $quantity <= $product['stock_quantity']) {
            if (addToCart($conn, $_SESSION['user_id'], $product_id, $quantity)) {
                $success = 'Product added to cart successfully!';
            } else {
                $error = 'Failed to add product to cart.';
            }
        } else {
            $error = 'Invalid quantity or insufficient stock.';
        }
    }
}

// Handle direct order (COD)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_now'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = 'Please login to place an order.';
    } else {
        $quantity = (int)$_POST['quantity'];
        $email = sanitizeInput($_POST['email']);
        $address = sanitizeInput($_POST['address']);
        $phone = sanitizeInput($_POST['phone']);
        
        if (empty($email) || empty($address) || empty($phone)) {
            $error = 'Please fill in all required fields.';
        } elseif ($quantity > 0 && $quantity <= $product['stock_quantity']) {
            // Calculate total
            $current_price = $product['discount'] > 0 ? 
                $product['price'] * (1 - $product['discount'] / 100) : $product['price'];
            $total = $current_price * $quantity;
            
            // Generate order number
            $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
            
            // Create order
            $shipping_address = "Email: $email\nPhone: $phone\nAddress: $address";
            
            $stmt = $conn->prepare("INSERT INTO orders (user_id, order_number, total_amount, shipping_address, status, payment_status, created_at) VALUES (?, ?, ?, ?, 'pending', 'pending', NOW())");
            $stmt->execute([$_SESSION['user_id'], $order_number, $total, $shipping_address]);
            $order_id = $conn->lastInsertId();
            
            // Add order item
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $product_id, $quantity, $current_price]);
            
                         $success = "Order placed successfully! Order #$order_number. Cash on Delivery (COD) will be collected at delivery.";
             // Redirect to order confirmation page
             header("Location: order-confirmation.php?id=$order_id");
             exit();
        } else {
            $error = 'Invalid quantity or insufficient stock.';
        }
    }
}

// Get related products
$related_products = getProductsByCategory($conn, $product['category_id'], 4);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - EtsyClone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .product-image {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .product-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .product-info {
            padding: 20px 0;
        }
        
        .product-title {
            font-size: 28px;
            font-weight: 600;
            color: #222;
            margin-bottom: 10px;
        }
        
        .product-price {
            font-size: 24px;
            font-weight: 700;
            color: #F1641E;
            margin-bottom: 20px;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 18px;
            margin-left: 10px;
        }
        
        .discount-badge {
            background: #F1641E;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .product-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .product-meta {
            margin-bottom: 20px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: #666;
        }
        
        .meta-item i {
            margin-right: 10px;
            color: #F1641E;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .quantity-selector label {
            margin-right: 15px;
            font-weight: 500;
        }
        
        .quantity-selector input {
            width: 80px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #F1641E;
            color: white;
        }
        
        .btn-primary:hover {
            background: #d55a1a;
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #222;
            border: 1px solid #ddd;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
        }
        
        .order-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .order-form h3 {
            margin-bottom: 15px;
            color: #222;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #222;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group textarea {
            height: 80px;
            resize: vertical;
        }
        
        .cod-info {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .cod-info h4 {
            color: #2e7d32;
            margin-bottom: 10px;
        }
        
        .cod-info p {
            color: #388e3c;
            margin: 0;
        }
        
        .related-products {
            margin-top: 40px;
        }
        
        .related-products h2 {
            margin-bottom: 20px;
            color: #222;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-2px);
        }
        
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .product-card-content {
            padding: 15px;
        }
        
        .product-card-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #222;
        }
        
        .product-card-price {
            color: #F1641E;
            font-weight: 600;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .form-row {
                grid-template-columns: 1fr;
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
                        <img src="assets/images/logo.svg" alt="EtsyClone" class="logo-img">
                    </a>
                </div>
            </div>
            
            <div class="header-right">
                <div class="user-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="profile.php" class="user-link"><?= htmlspecialchars($_SESSION['username']) ?></a>
                        <a href="cart.php" class="icon-link cart-icon">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-count"><?= getCartCount($conn, $_SESSION['user_id']) ?></span>
                        </a>
                        <a href="logout.php" class="user-link">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="user-link">Sign in</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div class="product-container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="product-grid">
            <div class="product-image">
                <img src="assets/images/products/<?= htmlspecialchars($product['image']) ?>" 
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            
            <div class="product-info">
                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="product-price">
                    $<?= number_format($product['discount'] > 0 ? 
                        $product['price'] * (1 - $product['discount'] / 100) : $product['price'], 2) ?>
                    <?php if ($product['discount'] > 0): ?>
                        <span class="original-price">$<?= number_format($product['price'], 2) ?></span>
                        <span class="discount-badge"><?= $product['discount'] ?>% OFF</span>
                    <?php endif; ?>
                </div>
                
                <div class="product-description">
                    <?= htmlspecialchars($product['description']) ?>
                </div>
                
                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Category: <?= htmlspecialchars($product['category_name']) ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-store"></i>
                        <span>Seller: <?= htmlspecialchars($product['seller_name']) ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-box"></i>
                        <span>Stock: <?= $product['stock_quantity'] ?> available</span>
                    </div>
                    <?php if ($product['rating'] > 0): ?>
                    <div class="meta-item">
                        <i class="fas fa-star"></i>
                        <span>Rating: <?= $product['rating'] ?>/5 (<?= $product['review_count'] ?> reviews)</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['stock_quantity'] > 0): ?>
                    <form method="POST" action="">
                        <div class="quantity-selector">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= $product['stock_quantity'] ?>">
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" name="add_to_cart" class="btn btn-secondary">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button type="button" onclick="showOrderForm()" class="btn btn-primary">
                                <i class="fas fa-credit-card"></i> Order Now (COD)
                            </button>
                        </div>
                    </form>
                    
                    <!-- Order Form (Hidden by default) -->
                    <div id="orderForm" style="display: none;">
                        <div class="cod-info">
                            <h4><i class="fas fa-money-bill-wave"></i> Cash on Delivery (COD)</h4>
                            <p>Pay when you receive your order. No advance payment required.</p>
                        </div>
                        
                        <form method="POST" action="" class="order-form">
                            <h3>Delivery Information</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" required 
                                           value="<?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '' ?>">
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Delivery Address *</label>
                                <textarea id="address" name="address" required placeholder="Enter your complete delivery address"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="order_quantity">Quantity</label>
                                <input type="number" id="order_quantity" name="quantity" value="1" min="1" max="<?= $product['stock_quantity'] ?>">
                            </div>
                            
                            <button type="submit" name="order_now" class="btn btn-primary">
                                <i class="fas fa-check"></i> Confirm Order (COD)
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i> This product is currently out of stock.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
        <div class="related-products">
            <h2>Related Products</h2>
            <div class="products-grid">
                <?php foreach ($related_products as $related): ?>
                    <?php if ($related['id'] != $product_id): ?>
                    <div class="product-card">
                        <a href="product.php?id=<?= $related['id'] ?>">
                            <img src="assets/images/products/<?= htmlspecialchars($related['image']) ?>" 
                                 alt="<?= htmlspecialchars($related['name']) ?>"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            <div class="product-card-content">
                                <div class="product-card-title"><?= htmlspecialchars($related['name']) ?></div>
                                <div class="product-card-price">
                                    $<?= number_format($related['discount'] > 0 ? 
                                        $related['price'] * (1 - $related['discount'] / 100) : $related['price'], 2) ?>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function showOrderForm() {
            document.getElementById('orderForm').style.display = 'block';
            document.getElementById('orderForm').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Sync quantity between forms
        document.getElementById('quantity').addEventListener('change', function() {
            document.getElementById('order_quantity').value = this.value;
        });
        
        document.getElementById('order_quantity').addEventListener('change', function() {
            document.getElementById('quantity').value = this.value;
        });
    </script>
</body>
</html> 