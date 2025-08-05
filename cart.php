<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=cart.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems($conn, $user_id);
$cart_total = 0;

// Calculate total
foreach ($cart_items as $item) {
    $current_price = $item['discount'] > 0 ? 
        $item['price'] * (1 - $item['discount'] / 100) : $item['price'];
    $cart_total += $current_price * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - EtsyClone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .cart-container {
            max-width: 1200px;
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
        
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 40px;
        }
        
        .cart-items {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 24px;
            border-bottom: 1px solid #e1e3df;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-image {
            width: 100px;
            height: 100px;
            margin-right: 20px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-details h3 {
            font-size: 18px;
            font-weight: 600;
            color: #222;
            margin-bottom: 8px;
        }
        
        .cart-item-price {
            font-size: 20px;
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
            width: 36px;
            height: 36px;
            border-radius: 6px;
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
            min-width: 30px;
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
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .remove-btn:hover {
            background: #f5c6cb;
        }
        
        .cart-summary {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 24px;
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .summary-title {
            font-size: 20px;
            font-weight: 700;
            color: #222;
            margin-bottom: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #666;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
            color: #222;
            margin: 20px 0;
            padding-top: 20px;
            border-top: 1px solid #e1e3df;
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
        
        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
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
        
        .empty-cart h2 {
            font-size: 24px;
            font-weight: 600;
            color: #222;
            margin-bottom: 12px;
        }
        
        .empty-cart p {
            font-size: 16px;
            color: #666;
            margin-bottom: 24px;
        }
        
        .continue-shopping {
            background: #222;
            color: #fff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        
        .continue-shopping:hover {
            background: #000;
        }
        
        .discount-badge {
            background: #d4e9d7;
            color: #155724;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #666;
            font-size: 16px;
            margin-right: 8px;
        }
        
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            
            .cart-item-image {
                margin-right: 0;
                margin-bottom: 16px;
            }
            
            .cart-item-actions {
                margin-left: 0;
                margin-top: 16px;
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
            
            <div class="header-right">
                <div class="user-actions">
                    <a href="profile.php" class="user-link">Profile</a>
                    <a href="logout.php" class="user-link">Logout</a>
                    <a href="wishlist.php" class="icon-link">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="cart.php" class="icon-link cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count"><?= count($cart_items) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="cart-container">
        <div class="cart-header">
            <h1>Shopping Cart</h1>
            <p><?= count($cart_items) ?> item<?= count($cart_items) !== 1 ? 's' : '' ?> in your cart</p>
        </div>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-bag"></i>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="index.php" class="continue-shopping">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <?php 
                        $current_price = $item['discount'] > 0 ? 
                            $item['price'] * (1 - $item['discount'] / 100) : $item['price'];
                        ?>
                        <div class="cart-item" data-cart-id="<?= $item['id'] ?>" data-product-id="<?= $item['product_id'] ?>">
                            <div class="cart-item-image">
                                <img src="assets/images/products/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                            </div>
                            <div class="cart-item-details">
                                <h3><?= htmlspecialchars($item['name']) ?></h3>
                                <div class="cart-item-price">
                                    <?php if ($item['discount'] > 0): ?>
                                        <span class="original-price">$<?= number_format($item['price'], 2) ?></span>
                                        <span class="discount-badge"><?= $item['discount'] ?>% off</span>
                                    <?php endif; ?>
                                    $<?= number_format($current_price, 2) ?>
                                </div>
                                <div class="cart-item-quantity">
                                    <button class="quantity-btn minus" onclick="updateQuantity(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)">-</button>
                                    <span class="quantity"><?= $item['quantity'] ?></span>
                                    <button class="quantity-btn plus" onclick="updateQuantity(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)">+</button>
                                </div>
                            </div>
                            <div class="cart-item-actions">
                                <button class="remove-btn" onclick="removeItem(<?= $item['id'] ?>)">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h3 class="summary-title">Order Summary</h3>
                    
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span>$<?= number_format($cart_total, 2) ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Tax</span>
                        <span>$<?= number_format($cart_total * 0.08, 2) ?></span>
                    </div>
                    
                    <div class="summary-total">
                        <span>Total</span>
                        <span>$<?= number_format($cart_total * 1.08, 2) ?></span>
                    </div>
                    
                    <button class="checkout-btn" onclick="proceedToCheckout()">
                        Proceed to Checkout
                    </button>
                    
                    <div style="text-align: center; margin-top: 16px;">
                        <a href="index.php" style="color: #666; text-decoration: none; font-size: 14px;">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function updateQuantity(cartId, newQuantity) {
            if (newQuantity <= 0) {
                removeItem(cartId);
                return;
            }
            
            fetch('ajax/update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cart_id: cartId,
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to update quantity');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        function removeItem(cartId) {
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                fetch('ajax/remove_from_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        cart_id: cartId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to remove item');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            }
        }
        
        function proceedToCheckout() {
            window.location.href = 'checkout.php';
        }
    </script>
</body>
</html> 