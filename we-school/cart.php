<?php
require_once 'includes/config.php';

// Calculate totals
$subtotal = 0;
$shipping = 10;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$total = $subtotal + $shipping;

include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4">Shopping Cart</h2>
    
    <?php if (!empty($_SESSION['cart'])): ?>
    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <?php foreach ($_SESSION['cart'] as $id => $item): 
                $itemTotal = $item['price'] * $item['quantity'];
            ?>
            <div class="card mb-3 p-3" id="cart-item-<?php echo $id; ?>">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" 
                             class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    <div class="col-md-4">
                        <h5 class="mb-1"><?php echo $item['name']; ?></h5>
                        <p class="text-muted mb-0"><?php echo formatPrice($item['price']); ?> each</p>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" onclick="updateCart(<?php echo $id; ?>, -1)">-</button>
                            <input type="text" class="form-control text-center" value="<?php echo $item['quantity']; ?>" readonly>
                            <button class="btn btn-outline-secondary" onclick="updateCart(<?php echo $id; ?>, 1)">+</button>
                        </div>
                    </div>
                    <div class="col-md-2 text-end">
                        <h6 class="mb-0 item-total-<?php echo $id; ?>"><?php echo formatPrice($itemTotal); ?></h6>
                    </div>
                    <div class="col-md-1 text-end">
                        <button class="btn btn-link text-danger" onclick="removeFromCart(<?php echo $id; ?>)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <a href="products.php" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left"></i> Continue Shopping
            </a>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span id="cart-subtotal"><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span><?php echo formatPrice($shipping); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong id="cart-total" class="text-primary"><?php echo formatPrice($total); ?></strong>
                    </div>
                    <a href="checkout.php" class="btn btn-dark w-100">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-muted"></i>
        <h3 class="mt-3">Your cart is empty</h3>
        <p class="text-muted">Add some products to your cart</p>
        <a href="products.php" class="btn btn-dark mt-3">Browse Products</a>
    </div>
    <?php endif; ?>
</div>

<script>
// Update cart quantity
function updateCart(id, change) {
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update&id=${id}&change=${change}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Refresh to show updated totals
        }
    });
}

// Remove from cart
function removeFromCart(id) {
    if (confirm('Remove this item?')) {
        fetch('cart-handler.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=remove&id=${id}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cart-item-' + id).remove();
                if (data.count === 0) location.reload();
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>