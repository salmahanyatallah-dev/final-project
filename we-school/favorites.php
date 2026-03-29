<?php
require_once 'includes/config.php';

$favIds = $_SESSION['favorites'] ?? [];

$favoriteProducts = [];
if (!empty($favIds)) {
    $placeholders = implode(',', array_fill(0, count($favIds), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($favIds);
    $favoriteProducts = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<section class="hero" style="min-height: 40vh; background: linear-gradient(135deg, rgba(62, 39, 35, 0.9) 0%, rgba(109, 76, 65, 0.95) 100%), url('https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=1920&h=600&fit=crop'); margin-bottom: 0;">
    <div class="hero-content">
        <span class="hero-subtitle">Your Collection</span>
        <h1 class="hero-title" style="font-size: clamp(2rem, 4vw, 3rem);">My Favorites ❤️</h1>
        <p class="hero-description" id="fav-count-text">
            <?php echo count($favoriteProducts); ?> items in your collection
        </p>
    </div>
</section>

<section class="section section-alt" style="padding-top: 40px;">
    <div class="container">
        
        <!-- رسالة لو فاضي -->
        <div id="empty-message" class="text-center py-5 <?php echo !empty($favoriteProducts) ? 'd-none' : ''; ?>">
            <i class="far fa-heart fa-4x text-muted mb-4"></i>
            <h3 class="text-muted mb-3">No favorites yet</h3>
            <p class="text-muted mb-4">Click the heart icon on products to add them here.</p>
            <a href="products.php" class="btn-primary">
                <i class="fas fa-coffee me-2"></i> Browse Products
            </a>
        </div>

        <!-- الشبكة -->
        <div class="products-grid" id="favorites-grid">
            <?php foreach ($favoriteProducts as $product): ?>
            <article class="product-card" id="fav-card-<?php echo $product['id']; ?>" data-id="<?php echo $product['id']; ?>">
                <div class="product-image-wrap">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                    
                    <!-- زر الإزالة -->
                    <button class="btn-fav active" 
                            onclick="removeFromFavorites(<?php echo $product['id']; ?>, this)"
                            style="background: #e74c3c;">
                        <i class="fas fa-times" style="color: white;"></i>
                    </button>
                </div>
                
                <div class="product-body">
                    <span class="product-meta"><?php echo ucfirst($product['category']); ?></span>
                    <h3 class="product-name"><?php echo $product['name']; ?></h3>
                    <p class="product-desc"><?php echo substr($product['description'], 0, 60); ?>...</p>
                    <div class="product-price"><?php echo number_format($product['price'], 2); ?> AED</div>
                    
                    <div class="product-actions">
                        <button class="btn-add" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)">
                            <i class="fas fa-cart-plus me-2"></i> Add to Cart
                        </button>
                        <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn-view">
                            <i class="fas fa-eye me-2"></i> View
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
// إزالة من المفضلة مع animation
function removeFromFavorites(id, btn) {
    const card = btn.closest('.product-card');
    
    // Animation للإخفاء
    card.style.transition = 'all 0.3s ease';
    card.style.opacity = '0';
    card.style.transform = 'scale(0.8)';
    
    // إرسال للسيرفر
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        // إزالة من DOM بعد الـ animation
        setTimeout(() => {
            card.remove();
            
            // تحديث العداد
            updateFavCount(data.count);
            document.getElementById('fav-count-text').textContent = data.count + ' items in your collection';
            
            // لو مفيش حاجة تانية، نظهر رسالة الفاضي
            if (document.querySelectorAll('#favorites-grid .product-card').length === 0) {
                document.getElementById('empty-message').classList.remove('d-none');
                document.getElementById('favorites-grid').classList.add('d-none');
            }
        }, 300);
    });
}

// إضافة منتج جديد للمفضلة (تُستدعى من صفحة Products)
function addToFavoritesFromProduct(productData) {
    const grid = document.getElementById('favorites-grid');
    const emptyMsg = document.getElementById('empty-message');
    
    // إخفاء رسالة الفاضي
    emptyMsg.classList.add('d-none');
    grid.classList.remove('d-none');
    
    // إنشاء الكارد الجديد
    const card = document.createElement('article');
    card.className = 'product-card';
    card.id = 'fav-card-' + productData.id;
    card.innerHTML = `
        <div class="product-image-wrap">
            <img src="${productData.image}" alt="${productData.name}" class="product-image">
            <button class="btn-fav active" onclick="removeFromFavorites(${productData.id}, this)" style="background: #e74c3c;">
                <i class="fas fa-times" style="color: white;"></i>
            </button>
        </div>
        <div class="product-body">
            <span class="product-meta">${productData.category}</span>
            <h3 class="product-name">${productData.name}</h3>
            <p class="product-desc">${productData.description.substring(0, 60)}...</p>
            <div class="product-price">${productData.price.toFixed(2)} AED</div>
            <div class="product-actions">
                <button class="btn-add" onclick="addToCart(${productData.id}, '${productData.name}', ${productData.price})">
                    <i class="fas fa-cart-plus me-2"></i> Add to Cart
                </button>
                <a href="product-details.php?id=${productData.id}" class="btn-view">
                    <i class="fas fa-eye me-2"></i> View
                </a>
            </div>
        </div>
    `;
    
    // إضافة للشبكة
    grid.insertBefore(card, grid.firstChild);
    
    // Animation للظهور
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    setTimeout(() => {
        card.style.transition = 'all 0.3s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    }, 10);
}

// تحديث العداد في الـ Navbar
function updateFavCount(count) {
    const badge = document.querySelector('.fav-badge');
    const navLink = document.querySelector('a[href="favorites.php"]');
    
    if (count > 0) {
        if (badge) {
            badge.textContent = count;
            badge.style.display = 'inline';
        } else if (navLink) {
            // إنشاء badge لو مش موجود
            const newBadge = document.createElement('span');
            newBadge.className = 'cart-badge fav-badge';
            newBadge.textContent = count;
            navLink.appendChild(newBadge);
        }
    } else if (badge) {
        badge.style.display = 'none';
    }
}
</script>

<?php include 'includes/footer.php'; ?>