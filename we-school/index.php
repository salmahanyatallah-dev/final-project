<?php
require_once 'includes/config.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY likes DESC LIMIT 4");
$featured = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <span class="hero-subtitle">Premium Coffee House</span>
        <h1 class="hero-title">Start Your Day With Perfect Coffee</h1>
        <p class="hero-description">
            Experience the finest selection of freshly roasted coffee beans, 
            crafted with passion and delivered to your doorstep.
        </p>
        <a href="products.php" class="btn-primary">
            <i class="fas fa-shopping-bag me-2"></i>
            Shop Now
        </a>
    </div>
</section>

<!-- Best Sellers -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Selection</span>
            <h2 class="section-title">Best Sellers</h2>
            <p class="section-subtitle">
                Discover our most loved coffee creations, handpicked by our customers
            </p>
        </div>
        
        <div class="products-grid">
            <?php foreach ($featured as $product): 
                $isFav = in_array($product['id'], $_SESSION['favorites']);
            ?>
            <article class="product-card">
                <div class="product-image-wrap">
                    <img src="<?php echo $product['image']; ?>" 
                         alt="<?php echo $product['name']; ?>" 
                         class="product-image"
                         onerror="this.src='https://via.placeholder.com/600x600/6D4C41/FFF8E1?text=<?php echo urlencode($product['name']); ?>'">
                    
                    <button class="btn-fav <?php echo $isFav ? 'active' : ''; ?>" 
                            onclick="toggleFav(<?php echo $product['id']; ?>, this)"
                            aria-label="Add to favorites">
                        <i class="fas fa-heart"></i>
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
                            Add to Cart
                        </button>
                        <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn-view">
                            View
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-xl">
            <a href="products.php" class="btn-primary">
                View All Products
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Features -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Why Choose Us</span>
            <h2 class="section-title">The Black Coffee Experience</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h4 class="feature-title">Free Delivery</h4>
                <p class="feature-text">Complimentary shipping on all orders over 100 AED, straight to your door.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h4 class="feature-title">Premium Quality</h4>
                <p class="feature-text">Hand-selected Arabica beans from the world's finest coffee regions.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="feature-title">24/7 Support</h4>
                <p class="feature-text">Our dedicated team is always here to assist you with any inquiries.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h4 class="feature-title">Sustainable</h4>
                <p class="feature-text">Eco-friendly sourcing and packaging for a better planet.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>