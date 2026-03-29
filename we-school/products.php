<?php
require_once 'includes/config.php';

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? '';

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Sort
switch ($sort) {
    case 'price_low': $sql .= " ORDER BY price ASC"; break;
    case 'price_high': $sql .= " ORDER BY price DESC"; break;
    case 'name': $sql .= " ORDER BY name ASC"; break;
    default: $sql .= " ORDER BY likes DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<!-- Products Header -->
<section class="hero" style="min-height: 40vh; background: linear-gradient(135deg, rgba(62, 39, 35, 0.9) 0%, rgba(109, 76, 65, 0.95) 100%), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1920&h=600&fit=crop'); margin-bottom: 0;">
    <div class="hero-content">
        <span class="hero-subtitle">Our Menu</span>
        <h1 class="hero-title" style="font-size: clamp(2rem, 4vw, 3rem);">Discover Our Coffee</h1>
        <p class="hero-description" style="max-width: 500px;">
            From classic espresso to specialty drinks, find your perfect cup.
        </p>
    </div>
</section>

<!-- Filters & Products -->
<section class="section section-alt" style="padding-top: 40px;">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="card border-0 mb-4 p-4" style="border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute" style="left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" id="searchInput" class="form-control" placeholder="Search coffee..." 
                               value="<?php echo htmlspecialchars($search); ?>"
                               style="padding-left: 40px; border-radius: var(--radius-full); border: 2px solid var(--beige);"
                               onkeyup="searchProducts(this.value)">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="products.php" class="btn <?php echo !$category ? 'btn-dark' : 'btn-outline-dark'; ?>" style="border-radius: var(--radius-full);">
                            All
                        </a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="?category=<?php echo $cat; ?>" 
                           class="btn <?php echo $category == $cat ? 'btn-dark' : 'btn-outline-dark'; ?>" 
                           style="border-radius: var(--radius-full); text-transform: capitalize;">
                            <?php echo $cat; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" onchange="window.location.href='?<?php echo $category ? "category=$category&" : ""; ?>sort='+this.value" 
                            style="border-radius: var(--radius-full); border: 2px solid var(--beige);">
                        <option value="">Sort by</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Results Count -->
        <p class="text-muted mb-4">
            Showing <strong><?php echo count($products); ?></strong> products
            <?php if ($category): ?> in <strong><?php echo ucfirst($category); ?></strong><?php endif; ?>
        </p>
        
        <!-- Products Grid -->
        <div class="products-grid" id="productsGrid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): 
                    $isFav = in_array($product['id'], $_SESSION['favorites']);
                ?>
                <article class="product-card" data-name="<?php echo strtolower($product['name']); ?>">
                    <div class="product-image-wrap">
                        <img src="<?php echo $product['image']; ?>" 
                             alt="<?php echo $product['name']; ?>" 
                             class="product-image"
                             onerror="this.src='https://via.placeholder.com/600x600/6D4C41/FFF8E1?text=<?php echo urlencode($product['name']); ?>'">
                        
                      <button class="btn-fav <?php echo $isFav ? 'active' : ''; ?>" 
        onclick="toggleFavAndSend(<?php echo $product['id']; ?>, this, {
            id: <?php echo $product['id']; ?>,
            name: '<?php echo addslashes($product['name']); ?>',
            image: '<?php echo addslashes($product['image']); ?>',
            category: '<?php echo $product['category']; ?>',
            description: '<?php echo addslashes($product['description']); ?>',
            price: <?php echo $product['price']; ?>
        })"
        aria-label="Add to favorites">
    <i class="<?php echo $isFav ? 'fas' : 'far'; ?> fa-heart"></i>
</button>
                    </div>
                    
                    <div class="product-body">
                        <span class="product-meta"><?php echo ucfirst($product['category']); ?></span>
                        <h3 class="product-name"><?php echo $product['name']; ?></h3>
                        <p class="product-desc"><?php echo substr($product['description'], 0, 60); ?>...</p>
                        <div class="product-price"><?php echo number_format($product['price'], 2); ?> AED</div>
                        
                        <div class="product-actions">
                            <button class="btn-add" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)">
                                <i class="fas fa-cart-plus me-2"></i>
                                Add
                            </button>
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn-view">
                                <i class="fas fa-eye me-2"></i>
                                View
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No products found</h4>
                    <p class="text-muted">Try adjusting your search or filters</p>
                    <a href="products.php" class="btn btn-dark mt-3" style="border-radius: var(--radius-full);">
                        Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function searchProducts(query) {
    const items = document.querySelectorAll('.product-card');
    query = query.toLowerCase();
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        item.style.display = name.includes(query) ? 'block' : 'none';
    });
}
</script>

<?php include 'includes/footer.php'; ?>