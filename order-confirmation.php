<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
    header('Location: index.php');
    exit();
}

// Get order details
$stmt = $conn->prepare("SELECT o.*, u.full_name, u.email FROM orders o 
                       LEFT JOIN users u ON o.user_id = u.id 
                       WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: index.php');
    exit();
}

// Get order items
$stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi 
                       LEFT JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - EtsyClone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .success-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .success-icon {
            font-size: 64px;
            color: #4caf50;
            margin-bottom: 20px;
        }
        
        .success-title {
            font-size: 32px;
            font-weight: 700;
            color: #222;
            margin-bottom: 10px;
        }
        
        .success-subtitle {
            color: #666;
            font-size: 18px;
        }
        
        .order-details {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .order-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .order-number {
            font-size: 24px;
            font-weight: 600;
            color: #F1641E;
            margin-bottom: 10px;
        }
        
        .order-date {
            color: #666;
            font-size: 14px;
        }
        
        .order-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-item {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .summary-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .summary-value {
            font-size: 18px;
            font-weight: 600;
            color: #222;
        }
        
        .order-items {
            margin-bottom: 30px;
        }
        
        .item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 20px;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            color: #222;
            margin-bottom: 5px;
        }
        
        .item-meta {
            color: #666;
            font-size: 14px;
        }
        
        .item-price {
            font-weight: 600;
            color: #F1641E;
        }
        
        .cod-info {
            background: #e8f5e8;
            border: 2px solid #4caf50;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .cod-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .cod-icon {
            font-size: 24px;
            color: #4caf50;
            margin-right: 15px;
        }
        
        .cod-title {
            font-size: 20px;
            font-weight: 600;
            color: #2e7d32;
        }
        
        .cod-description {
            color: #388e3c;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .cod-features {
            list-style: none;
            padding: 0;
        }
        
        .cod-features li {
            color: #388e3c;
            margin-bottom: 8px;
            padding-left: 20px;
            position: relative;
        }
        
        .cod-features li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #4caf50;
            font-weight: bold;
        }
        
        .delivery-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .delivery-title {
            font-size: 18px;
            font-weight: 600;
            color: #222;
            margin-bottom: 15px;
        }
        
        .delivery-details {
            color: #666;
            line-height: 1.6;
            white-space: pre-line;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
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
        
        @media (max-width: 768px) {
            .confirmation-container {
                margin: 20px auto;
                padding: 15px;
            }
            
            .order-summary {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .item {
                flex-direction: column;
                text-align: center;
            }
            
            .item-image {
                margin-right: 0;
                margin-bottom: 15px;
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
                    <a href="profile.php" class="user-link"><?= htmlspecialchars($_SESSION['username']) ?></a>
                    <a href="cart.php" class="icon-link cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count"><?= getCartCount($conn, $_SESSION['user_id']) ?></span>
                    </a>
                    <a href="logout.php" class="user-link">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="confirmation-container">
        <!-- Success Header -->
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="success-title">Order Confirmed!</h1>
            <p class="success-subtitle">Thank you for your order. We'll process it right away.</p>
        </div>

        <!-- Order Details -->
        <div class="order-details">
            <div class="order-header">
                <div class="order-number">Order #<?= htmlspecialchars($order['order_number']) ?></div>
                <div class="order-date">Placed on <?= date('F j, Y \a\t g:i A', strtotime($order['created_at'])) ?></div>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <div class="summary-item">
                    <div class="summary-label">Total Amount</div>
                    <div class="summary-value">$<?= number_format($order['total_amount'], 2) ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Payment Method</div>
                    <div class="summary-value">Cash on Delivery</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Order Status</div>
                    <div class="summary-value"><?= ucfirst($order['status']) ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Items</div>
                    <div class="summary-value"><?= count($order_items) ?></div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="order-items">
                <h3 style="margin-bottom: 20px; color: #222;">Order Items</h3>
                <?php foreach ($order_items as $item): ?>
                <div class="item">
                    <div class="item-image">
                        <img src="assets/images/products/<?= htmlspecialchars($item['image']) ?>" 
                             alt="<?= htmlspecialchars($item['name']) ?>"
                             onerror="this.src='assets/images/placeholder.jpg'">
                    </div>
                    <div class="item-details">
                        <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="item-meta">Quantity: <?= $item['quantity'] ?></div>
                    </div>
                    <div class="item-price">$<?= number_format($item['price'], 2) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- COD Information -->
        <div class="cod-info">
            <div class="cod-header">
                <div class="cod-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="cod-title">Cash on Delivery (COD)</div>
            </div>
            <div class="cod-description">
                Your order will be delivered to your address and payment will be collected upon delivery.
            </div>
            <ul class="cod-features">
                <li>No advance payment required</li>
                <li>Pay only when you receive your order</li>
                <li>Secure and convenient payment method</li>
                <li>Free home delivery included</li>
            </ul>
        </div>

        <!-- Delivery Information -->
        <div class="delivery-info">
            <div class="delivery-title">
                <i class="fas fa-truck"></i> Delivery Information
            </div>
            <div class="delivery-details"><?= htmlspecialchars($order['shipping_address']) ?></div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Continue Shopping
            </a>
            <a href="profile.php" class="btn btn-secondary">
                <i class="fas fa-user"></i> View My Orders
            </a>
        </div>
    </div>

    <script>
        // Auto-scroll to top
        window.scrollTo(0, 0);
    </script>
</body>
</html> 