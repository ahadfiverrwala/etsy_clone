<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=checkout.php');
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

$error = '';
$success = '';

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitizeInput($_POST['shipping_address']);
    $card_number = sanitizeInput($_POST['card_number']);
    $expiry_date = sanitizeInput($_POST['expiry_date']);
    $cvv = sanitizeInput($_POST['cvv']);
    $cardholder_name = sanitizeInput($_POST['cardholder_name']);
    
    if (empty($shipping_address) || empty($card_number) || empty($expiry_date) || empty($cvv) || empty($cardholder_name)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($card_number) < 13 || strlen($card_number) > 19) {
        $error = 'Please enter a valid card number.';
    } elseif (strlen($cvv) < 3 || strlen($cvv) > 4) {
        $error = 'Please enter a valid CVV.';
    } else {
        // Generate order number
        $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
        
        // Calculate final total with tax
        $tax = $cart_total * 0.08;
        $final_total = $cart_total + $tax;
        
        // Create order
        $order_id = createOrder($conn, $user_id, $final_total, $shipping_address);
        
        if ($order_id) {
            // Add order items
            addOrderItems($conn, $order_id, $cart_items);
            
            // Clear user cart
            clearUserCart($conn, $user_id);
            
            $success = 'Order placed successfully! Your order number is: ' . $order_number;
            
            // Redirect to order confirmation after 3 seconds
            header("refresh:3;url=order-confirmation.php?order_id=" . $order_id);
        } else {
            $error = 'Failed to create order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - EtsyClone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .checkout-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .checkout-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }
        
        .checkout-content {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
        }
        
        .checkout-form {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 32px;
        }
        
        .form-section {
            margin-bottom: 32px;
        }
        
        .form-section:last-child {
            margin-bottom: 0;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #222;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #222;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e1e3df;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #222;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .card-icons {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        
        .card-icon {
            width: 40px;
            height: 25px;
            background: #f5f5f5;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #666;
        }
        
        .checkout-summary {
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
        
        .order-items {
            margin-bottom: 20px;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e1e3df;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 50px;
            height: 50px;
            margin-right: 12px;
            border-radius: 4px;
            overflow: hidden;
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
            font-size: 14px;
            font-weight: 600;
            color: #222;
            margin-bottom: 4px;
        }
        
        .item-price {
            font-size: 14px;
            color: #666;
        }
        
        .item-quantity {
            font-size: 12px;
            color: #999;
        }
        
        .summary-breakdown {
            border-top: 1px solid #e1e3df;
            padding-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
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
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e1e3df;
        }
        
        .place-order-btn {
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
            margin-top: 20px;
        }
        
        .place-order-btn:hover {
            background: #000;
        }
        
        .place-order-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .success-message {
            background: #d4e9d7;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .checkout-summary {
                position: static;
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

    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Checkout</h1>
            <p>Complete your purchase</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message"><?= $success ?></div>
        <?php endif; ?>
        
        <div class="checkout-content">
            <div class="checkout-form">
                <form method="POST" action="" id="checkoutForm">
                    <div class="form-section">
                        <h2 class="section-title">Shipping Information</h2>
                        <div class="form-group">
                            <label for="shipping_address">Shipping Address</label>
                            <textarea id="shipping_address" name="shipping_address" rows="4" required><?= isset($_POST['shipping_address']) ? htmlspecialchars($_POST['shipping_address']) : '' ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2 class="section-title">Payment Information</h2>
                        <div class="form-group">
                            <label for="cardholder_name">Cardholder Name</label>
                            <input type="text" id="cardholder_name" name="cardholder_name" required value="<?= isset($_POST['cardholder_name']) ? htmlspecialchars($_POST['cardholder_name']) : '' ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="card_number">Card Number</label>
                            <input type="text" id="card_number" name="card_number" maxlength="19" required value="<?= isset($_POST['card_number']) ? htmlspecialchars($_POST['card_number']) : '' ?>">
                            <div class="card-icons">
                                <div class="card-icon">VISA</div>
                                <div class="card-icon">MC</div>
                                <div class="card-icon">AMEX</div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" maxlength="5" required value="<?= isset($_POST['expiry_date']) ? htmlspecialchars($_POST['expiry_date']) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" maxlength="4" required value="<?= isset($_POST['cvv']) ? htmlspecialchars($_POST['cvv']) : '' ?>">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="checkout-summary">
                <h3 class="summary-title">Order Summary</h3>
                
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                        <?php 
                        $current_price = $item['discount'] > 0 ? 
                            $item['price'] * (1 - $item['discount'] / 100) : $item['price'];
                        ?>
                        <div class="order-item">
                            <div class="item-image">
                                <img src="assets/images/products/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                            </div>
                            <div class="item-details">
                                <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                                <div class="item-price">$<?= number_format($current_price, 2) ?></div>
                                <div class="item-quantity">Qty: <?= $item['quantity'] ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-breakdown">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$<?= number_format($cart_total, 2) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax</span>
                        <span>$<?= number_format($cart_total * 0.08, 2) ?></span>
                    </div>
                    
                    <div class="summary-total">
                        <span>Total</span>
                        <span>$<?= number_format($cart_total * 1.08, 2) ?></span>
                    </div>
                </div>
                
                <button type="submit" form="checkoutForm" class="place-order-btn">
                    Place Order
                </button>
            </div>
        </div>
    </div>

    <script>
        // Card number formatting
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            e.target.value = value;
        });
        
        // Expiry date formatting
        document.getElementById('expiry_date').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
        
        // CVV validation
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
        
        // Form validation
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
            const expiryDate = document.getElementById('expiry_date').value;
            const cvv = document.getElementById('cvv').value;
            
            if (cardNumber.length < 13 || cardNumber.length > 19) {
                e.preventDefault();
                alert('Please enter a valid card number.');
                return;
            }
            
            if (!/^\d{2}\/\d{2}$/.test(expiryDate)) {
                e.preventDefault();
                alert('Please enter a valid expiry date (MM/YY).');
                return;
            }
            
            if (cvv.length < 3 || cvv.length > 4) {
                e.preventDefault();
                alert('Please enter a valid CVV.');
                return;
            }
        });
    </script>
</body>
</html> 