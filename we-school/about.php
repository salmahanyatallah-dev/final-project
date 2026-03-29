<?php
require_once 'includes/config.php';

include 'includes/header.php';
?>

<!-- About Hero -->
<section class="hero" style="min-height: 60vh; background: linear-gradient(135deg, rgba(62, 39, 35, 0.9) 0%, rgba(109, 76, 65, 0.95) 100%), url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1920&h=800&fit=crop');">
    <div class="hero-content">
        <span class="hero-subtitle">Our Story</span>
        <h1 class="hero-title">Crafting Perfect Coffee Since 2010</h1>
        <p class="hero-description">
            From a small corner café to Dubai's most beloved coffee destination, 
            our passion for exceptional coffee drives everything we do.
        </p>
    </div>
</section>

<!-- Our Story -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800&h=600&fit=crop" 
                     alt="Our Coffee Shop" 
                     style="width: 100%; height: 450px; object-fit: cover; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <span class="section-label">Who We Are</span>
                <h2 class="section-title text-start">Passion in Every Cup</h2>
                <p style="font-size: 1.1rem; color: var(--text-light); line-height: 1.9; margin-bottom: 20px;">
                    Black Coffee began with a simple mission: to serve the perfect cup of coffee to every customer. 
                    What started as a small family-owned café has grown into one of Dubai's most beloved coffee destinations.
                </p>
                <p style="font-size: 1.1rem; color: var(--text-light); line-height: 1.9; margin-bottom: 30px;">
                    We source our beans directly from sustainable farms in Ethiopia, Colombia, and Brazil. 
                    Each batch is carefully roasted in-house by our master roasters to bring out unique flavor profiles.
                </p>
                
                <div class="d-flex gap-3 mt-4">
                    <a href="products.php" class="btn-primary">
                        <i class="fas fa-coffee me-2"></i> Explore Menu
                    </a>
                    <a href="contact.php" class="btn-view">
                        <i class="fas fa-envelope me-2"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section section-alt">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card">
                    <span class="stats-number">15+</span>
                    <span class="stats-label">Years Experience</span>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card">
                    <span class="stats-number">50K+</span>
                    <span class="stats-label">Happy Customers</span>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card">
                    <span class="stats-number">25+</span>
                    <span class="stats-label">Coffee Varieties</span>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stats-card">
                    <span class="stats-number">12</span>
                    <span class="stats-label">Expert Baristas</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Promise</span>
            <h2 class="section-title">Why Choose Black Coffee</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card" style="height: 100%;">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4 class="feature-title">Premium Quality</h4>
                    <p class="feature-text">We use only the top 1% of Arabica beans, carefully selected from the world's best growing regions.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card" style="height: 100%;">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4 class="feature-title">Made with Love</h4>
                    <p class="feature-text">Every cup is crafted with passion by our trained baristas who truly care about your experience.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card" style="height: 100%;">
                    <div class="feature-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4 class="feature-title">Sustainable</h4>
                    <p class="feature-text">We partner with fair-trade farms and use eco-friendly packaging to protect our planet.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Process -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-label">How We Work</span>
            <h2 class="section-title">From Bean to Cup</h2>
        </div>
        
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div style="width: 100px; height: 100px; background: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: var(--shadow-sm);">
                    <i class="fas fa-globe fa-2x" style="color: var(--coffee-medium);"></i>
                </div>
                <h5 style="font-weight: 600; margin-bottom: 8px;">1. Source</h5>
                <p class="text-muted small">Ethical farms worldwide</p>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div style="width: 100px; height: 100px; background: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: var(--shadow-sm);">
                    <i class="fas fa-fire fa-2x" style="color: var(--coffee-medium);"></i>
                </div>
                <h5 style="font-weight: 600; margin-bottom: 8px;">2. Roast</h5>
                <p class="text-muted small">Small batch roasting</p>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div style="width: 100px; height: 100px; background: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: var(--shadow-sm);">
                    <i class="fas fa-tint fa-2x" style="color: var(--coffee-medium);"></i>
                </div>
                <h5 style="font-weight: 600; margin-bottom: 8px;">3. Brew</h5>
                <p class="text-muted small">Precision extraction</p>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div style="width: 100px; height: 100px; background: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: var(--shadow-sm);">
                    <i class="fas fa-mug-hot fa-2x" style="color: var(--coffee-medium);"></i>
                </div>
                <h5 style="font-weight: 600; margin-bottom: 8px;">4. Serve</h5>
                <p class="text-muted small">Perfect presentation</p>
            </div>
        </div>
    </div>
</section>

<!-- Visit Us -->
<section class="section">
    <div class="container">
        <div class="card border-0 overflow-hidden" style="border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <div class="row g-0">
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800&h=600&fit=crop" 
                         alt="Our Café" 
                         style="width: 100%; height: 100%; object-fit: cover; min-height: 400px;">
                </div>
                <div class="col-md-6 p-5 d-flex flex-column justify-content-center" style="background: linear-gradient(135deg, var(--cream) 0%, var(--beige) 100%);">
                    <span class="section-label">Visit Us</span>
                    <h2 class="section-title text-start mb-4">Experience Black Coffee</h2>
                    <p style="font-size: 1.1rem; color: var(--text-light); margin-bottom: 30px; line-height: 1.8;">
                        Step into our cozy café and immerse yourself in the aroma of freshly roasted beans. 
                        Enjoy our comfortable seating, free WiFi, and welcoming atmosphere.
                    </p>
                    
                    <ul class="list-unstyled" style="color: var(--text-light); margin-bottom: 30px;">
                        <li class="mb-3"><i class="fas fa-map-marker-alt me-3" style="color: var(--coffee-medium); width: 20px;"></i> Downtown Dubai, Sheikh Zayed Road</li>
                        <li class="mb-3"><i class="fas fa-clock me-3" style="color: var(--coffee-medium); width: 20px;"></i> Open Daily: 7AM - 11PM</li>
                        <li class="mb-3"><i class="fas fa-phone me-3" style="color: var(--coffee-medium); width: 20px;"></i> +971 50 123 4567</li>
                        <li><i class="fas fa-envelope me-3" style="color: var(--coffee-medium); width: 20px;"></i> hello@blackcoffee.com</li>
                    </ul>
                    
                    <a href="contact.php" class="btn-primary" style="align-self: flex-start;">
                        <i class="fas fa-directions me-2"></i> Get Directions
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>