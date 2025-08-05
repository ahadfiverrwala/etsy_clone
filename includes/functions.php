<?php
// Product functions
function getFeaturedProducts($conn, $limit = 8) {
    $limit = (int)$limit;
    $stmt = $conn->prepare("SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTrendingProducts($conn, $limit = 6) {
    $limit = (int)$limit;
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY views DESC LIMIT $limit");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDealsProducts($conn, $limit = 8) {
    $limit = (int)$limit;
    $stmt = $conn->prepare("SELECT * FROM products WHERE discount > 0 ORDER BY discount DESC LIMIT $limit");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductsByCategory($conn, $category_id, $limit = 12) {
    $limit = (int)$limit;
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute([$category_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function searchProducts($conn, $search_term, $limit = 20) {
    $limit = (int)$limit;
    $search_term = "%$search_term%";
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute([$search_term, $search_term]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($conn, $id) {
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name, u.username as seller_name FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           LEFT JOIN users u ON p.seller_id = u.id 
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Category functions
function getCategories($conn) {
    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCategoryById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// User functions
function registerUser($conn, $username, $email, $password, $full_name) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, created_at) VALUES (?, ?, ?, ?, NOW())");
    return $stmt->execute([$username, $email, $hashed_password, $full_name]);
}

function loginUser($conn, $email, $password) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function getUserById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Cart functions
function addToCart($conn, $user_id, $product_id, $quantity = 1) {
    // Check if item already in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing) {
        // Update quantity
        $new_quantity = $existing['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        return $stmt->execute([$new_quantity, $existing['id']]);
    } else {
        // Add new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, created_at) VALUES (?, ?, ?, NOW())");
        return $stmt->execute([$user_id, $product_id, $quantity]);
    }
}

function getCartItems($conn, $user_id) {
    $stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.image, p.discount FROM cart c 
                           LEFT JOIN products p ON c.product_id = p.id 
                           WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateCartQuantity($conn, $cart_id, $quantity) {
    if ($quantity <= 0) {
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
        return $stmt->execute([$cart_id]);
    } else {
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        return $stmt->execute([$quantity, $cart_id]);
    }
}

function removeFromCart($conn, $cart_id) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    return $stmt->execute([$cart_id]);
}

function getCartCount($conn, $user_id) {
    $stmt = $conn->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'] ? $result['count'] : 0;
}

// Order functions
function createOrder($conn, $user_id, $total_amount, $shipping_address) {
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
    $stmt->execute([$user_id, $total_amount, $shipping_address]);
    return $conn->lastInsertId();
}

function addOrderItems($conn, $order_id, $cart_items) {
    foreach ($cart_items as $item) {
        $current_price = $item['discount'] > 0 ? 
            $item['price'] * (1 - $item['discount'] / 100) : $item['price'];
        
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $current_price]);
    }
}

function clearUserCart($conn, $user_id) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    return $stmt->execute([$user_id]);
}

// Wishlist functions
function addToWishlist($conn, $user_id, $product_id) {
    $stmt = $conn->prepare("INSERT IGNORE INTO wishlist (user_id, product_id, created_at) VALUES (?, ?, NOW())");
    return $stmt->execute([$user_id, $product_id]);
}

function removeFromWishlist($conn, $user_id, $product_id) {
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$user_id, $product_id]);
}

function getWishlistItems($conn, $user_id) {
    $stmt = $conn->prepare("SELECT w.*, p.name, p.price, p.image, p.discount FROM wishlist w 
                           LEFT JOIN products p ON w.product_id = p.id 
                           WHERE w.user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Utility functions
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function calculateDiscount($original_price, $discount_percent) {
    return $original_price * (1 - $discount_percent / 100);
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function generateSlug($text) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
}

// Image upload function
function uploadImage($file, $target_dir = 'assets/images/products/') {
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        return false;
    }
    
    $file_name = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $file_name;
    }
    
    return false;
}
?> 