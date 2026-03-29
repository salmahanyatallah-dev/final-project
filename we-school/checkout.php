<?php
// checkout.php - Checkout Page
require_once 'includes/config.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Calculate totals
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 10;
$total = $subtotal + $shipping;

// Handle form submission
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email';
    } else {
        try {
            // Start transaction
            $pdo->beginTransaction();
            
            // Insert or get user
            $userStmt = $pdo->prepare("INSERT INTO users (name, email, phone, address) 
                                      VALUES (?, ?, ?, ?) 
                                      ON DUPLICATE KEY UPDATE phone=?, address=?");
            $userStmt->execute([$name, $email, $phone, $address, $phone, $address]);
            $userId = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM users WHERE email='$email'")->fetchColumn();
            
            // Insert order
            $orderStmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, phone) 
                                       VALUES (?, ?, ?, ?)");
            $orderStmt->execute([$userId, $total, $address, $phone]);
            $orderId = $pdo->lastInsertId();
            
            // Insert order items
            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) 
                                      VALUES (?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
            }
            
            $pdo->commit();
            
            // Clear cart
            $_SESSION['cart'] = [];
            $success = true;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Order failed: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4">Checkout</h2>
    
    <?php if ($success): ?>
    <div class="alert alert-success text-center py-5">
        <i class="bi bi-check-circle display-1"></i>
        <h3 class="mt-3">Order Placed Successfully!</h3>
        <p>Thank you for your order. We'll contact you shortly.</p>
        <a href="index.php" class="btn btn-coffee mt-3">Continue Shopping</a>
    </div>
    <?php else: ?>
    
    <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Checkout Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Shipping Information</h4>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" required 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Shipping Address *</label>
                            <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-coffee btn-lg w-100">
                            Place Order (<?php echo number_format($total, 2); ?> AED)
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h4 class="card-title mb-4">Order Summary</h4>
                    
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span><?php echo number_format($item['price'] * $item['quantity'], 2); ?> AED</span>
                    </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span><?php echo number_format($subtotal, 2); ?> AED</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span><?php echo number_format($shipping, 2); ?> AED</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <h5>Total</h5>
                        <h5><?php echo number_format($total, 2); ?> AED</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>