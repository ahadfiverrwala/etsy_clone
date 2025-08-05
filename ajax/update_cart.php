<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to update cart']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['cart_id']) || !isset($input['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = (int)$input['cart_id'];
$quantity = (int)$input['quantity'];

// Validate quantity
if ($quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit();
}

// Check if cart item belongs to user
$stmt = $conn->prepare("SELECT c.*, p.stock_quantity FROM cart c 
                       JOIN products p ON c.product_id = p.id 
                       WHERE c.id = ? AND c.user_id = ?");
$stmt->execute([$cart_id, $user_id]);
$cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cart_item) {
    echo json_encode(['success' => false, 'message' => 'Cart item not found']);
    exit();
}

// Check stock availability if quantity > 0
if ($quantity > 0 && $cart_item['stock_quantity'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
    exit();
}

// Update cart quantity
if (updateCartQuantity($conn, $cart_id, $quantity)) {
    // Get updated cart count
    $cart_count = getCartCount($conn, $user_id);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Cart updated successfully',
        'cart_count' => $cart_count
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
}
?> 