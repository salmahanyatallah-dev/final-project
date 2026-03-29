<?php
require_once 'includes/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: products.php');
    exit;
}

// Get product from database
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Get related products
$related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$related->execute([$product['category'], $id]);
$relatedProducts = $related->fetchAll();

$isFav = in_array($id, $_SESSION['favorites']);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            <div class="position-relative">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" 
                     class="img-fluid rounded shadow w-100" style="max-height: 500px; object-fit: cover;">
                
                <!-- Favorite Button -->
                <button onclick="toggleFavorite(<?php echo $id; ?>, this)" 
                        class="btn btn-light position-absolute top-0 end-0 m-3 rounded-circle"
                        style="width: 50px; height: 50px;">
                    <i class="bi bi-heart<?php echo $isFav ? '-fill text-danger' : ''; ?> fs-4"></i>
                </button>
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                    <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
                </ol>
            </nav>
            
            <span class="badge bg-secondary mb-2"><?php echo ucfirst($product['category']); ?></span>
            <h1 class="mb-3"><?php echo $product['name']; ?></h1>
            
            <div class="mb-3">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-half text-warning"></i>
                <span class="text-muted">(<?php echo $product['likes']; ?> likes)</span>
            </div>
            
            <h2 class="text-primary mb-4"><?php echo formatPrice($product['price']); ?></h2>
            
            <p class="lead mb-4"><?php echo $product['description']; ?></p>
            
            <!-- Quantity -->
            <div class="mb-4">
                <label class="form-label fw-bold">Quantity</label>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary" onclick="changeQty(-1)">-</button>
                    <input type="number" id="qty" value="1" min="1" max="<?php echo $product['stock']; ?>" 
                           class="form-control text-center" style="width: 80px;" readonly>
                    <button class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                    <span class="text-muted ms-2"><?php echo $product['stock']; ?> available</span>
                </div>
            </div>
            
            <!-- Add to Cart -->
            <button onclick="addToCartDetail(<?php echo $id; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)" 
                    class="btn btn-dark btn-lg w-100 mb-3">
                <i class="bi bi-cart-plus me-2"></i> Add to Cart
            </button>
            
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark border"><i class="bi bi-truck me-1"></i> Free delivery over 100 AED</span>
                <span class="badge bg-light text-dark border"><i class="bi bi-shield-check me-1"></i> Quality guaranteed</span>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (count($relatedProducts) > 0): ?>
    <hr class="my-5">
    <h3 class="mb-4">You May Also Like</h3>
    <div class="row g-4">
        <?php foreach ($relatedProducts as $p): ?>
        <div class="col-md-3">
            <div class="card h-100">
                <img src="<?php echo $p['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5><?php echo $p['name']; ?></h5>
                    <p class="text-primary fw-bold"><?php echo formatPrice($p['price']); ?></p>
                    <a href="product-details.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-dark w-100">View</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
let currentQty = 1;

function changeQty(change) {
    const input = document.getElementById('qty');
    let val = parseInt(input.value) + change;
    const max = parseInt(input.max);
    if (val >= 1 && val <= max) {
        input.value = val;
        currentQty = val;
    }
}

function addToCartDetail(id, name, price) {
    const qty = document.getElementById('qty').value;
    
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=add&id=${id}&name=${encodeURIComponent(name)}&price=${price}&qty=${qty}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(name + ' added to cart! (' + qty + ' items)');
            // Update cart badge if exists
            const badge = document.querySelector('.cart-badge');
            if (badge) badge.textContent = data.count;
        }
    });
}

function toggleFavorite(id, btn) {
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        const icon = btn.querySelector('i');
        if (data.fav) {
            icon.className = 'bi bi-heart-fill text-danger fs-4';
            alert('Added to favorites!');
        } else {
            icon.className = 'bi bi-heart fs-4';
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>