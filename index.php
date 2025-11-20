<?php 
$current_page = 'home';
$page_title = 'Home - BSH Sports';
include 'includes/header.php'; 
?>

<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, rgba(107, 169, 50, 0.95) 0%, rgba(90, 144, 40, 0.95) 100%),
                    url('images/hero-bg.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="25" fill="rgba(255,255,255,0.05)"/></svg>');
        background-size: 60px 60px;
        opacity: 0.3;
    }

    .hero-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }

    .hero-text {
        max-width: 600px;
        animation: fadeInLeft 0.8s ease;
    }

    .hero-text h1 {
        color: white;
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 16px;
        line-height: 1.2;
        text-shadow: 0 3px 10px rgba(0,0,0,0.3);
    }

    .hero-text p {
        color: rgba(255,255,255,0.95);
        font-size: 1.1rem;
        margin-bottom: 28px;
        line-height: 1.7;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-hero {
        padding: 13px 28px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary {
        background: white;
        color: #6ba932;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn-primary:hover {
        background: #f8f9fa;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    .btn-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-secondary:hover {
        background: white;
        color: #6ba932;
        transform: translateY(-3px);
    }

    /* Categories Section */
    .categories-section {
        padding: 50px 0;
        background: #f8f9fa;
    }

    .section-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-header h2 {
        font-size: 2rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .section-header p {
        color: #666;
        font-size: 1rem;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }

    .category-card {
        background: white;
        border-radius: 14px;
        padding: 28px 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border: 2px solid transparent;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }

    .category-card:hover {
        transform: translateY(-8px);
        border-color: #6ba932;
        box-shadow: 0 8px 25px rgba(107, 169, 50, 0.15);
    }

    .category-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        transition: all 0.3s ease;
    }

    .category-card:hover .category-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .category-icon i {
        font-size: 32px;
        color: white;
    }

    .category-card h3 {
        font-size: 1.15rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .category-card p {
        color: #666;
        font-size: 0.88rem;
        margin: 0;
    }

    /* Featured Products Section */
    .featured-section {
        padding: 50px 0;
        background: white;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        border-color: #6ba932;
    }

    .product-image {
        width: 100%;
        height: 200px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #ff4444;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .product-info {
        padding: 16px;
    }

    .product-category {
        color: #6ba932;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .product-name {
        font-size: 1rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .product-price {
        font-size: 1.3rem;
        color: #6ba932;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .btn-add-cart {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(107, 169, 50, 0.3);
    }

    /* Features Section */
    .features-section {
        padding: 50px 0;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 28px;
    }

    .feature-item {
        text-align: center;
        padding: 20px;
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .feature-icon i {
        font-size: 28px;
        color: white;
    }

    .feature-item h3 {
        font-size: 1.1rem;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .feature-item p {
        font-size: 0.88rem;
        opacity: 0.9;
        margin: 0;
        line-height: 1.6;
    }

    /* Animations */
    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-section {
            padding: 50px 0;
        }

        .hero-text h1 {
            font-size: 2rem;
        }

        .hero-text p {
            font-size: 1rem;
        }

        .categories-section,
        .featured-section,
        .features-section {
            padding: 35px 0;
        }

        .section-header h2 {
            font-size: 1.6rem;
        }

        .categories-grid,
        .products-grid {
            gap: 16px;
        }

        .features-grid {
            gap: 20px;
        }
    }

    @media (max-width: 576px) {
        .hero-section {
            padding: 40px 0;
        }

        .hero-text h1 {
            font-size: 1.75rem;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .btn-hero {
            width: 100%;
            justify-content: center;
        }

        .section-header h2 {
            font-size: 1.5rem;
        }

        .category-icon {
            width: 60px;
            height: 60px;
        }

        .category-icon i {
            font-size: 28px;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Your Premier Sports Equipment Destination</h1>
            <p>Discover quality sports gear for every athlete. From beginners to champions, we've got everything you need to play your best game.</p>
            <div class="hero-buttons">
                <a href="shop.php" class="btn-hero btn-primary">
                    <i class="fas fa-shopping-bag"></i>
                    Shop Now
                </a>
                <a href="pages/about.php" class="btn-hero btn-secondary">
                    <i class="fas fa-info-circle"></i>
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Shop by Category</h2>
            <p>Find the perfect equipment for your favorite sport</p>
        </div>
        <div class="categories-grid">
            <a href="shop.php?category=badminton" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-shuttlecock"></i>
                </div>
                <h3>Badminton</h3>
                <p>Rackets, shuttlecocks & more</p>
            </a>

            <a href="shop.php?category=basketball" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-basketball-ball"></i>
                </div>
                <h3>Basketball</h3>
                <p>Balls, shoes & accessories</p>
            </a>

            <a href="shop.php?category=volleyball" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-volleyball-ball"></i>
                </div>
                <h3>Volleyball</h3>
                <p>Balls, nets & training gear</p>
            </a>

            <a href="shop.php?category=tennis" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-table-tennis"></i>
                </div>
                <h3>Tennis</h3>
                <p>Rackets, balls & equipment</p>
            </a>

            <a href="shop.php?category=fitness" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h3>Fitness</h3>
                <p>Weights, mats & accessories</p>
            </a>

            <a href="shop.php?category=shoes" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-shoe-prints"></i>
                </div>
                <h3>Sports Shoes</h3>
                <p>Performance footwear</p>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Check out our best-selling sports equipment</p>
        </div>
        <div class="products-grid">
            <!-- Sample Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <span class="product-badge">NEW</span>
                    <i class="fas fa-image" style="font-size: 60px; color: #ddd;"></i>
                </div>
                <div class="product-info">
                    <div class="product-category">Badminton</div>
                    <div class="product-name">Professional Badminton Racket</div>
                    <div class="product-price">₱1,299</div>
                    <button class="btn-add-cart">
                        <i class="fas fa-shopping-cart"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Sample Product 2 -->
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-image" style="font-size: 60px; color: #ddd;"></i>
                </div>
                <div class="product-info">
                    <div class="product-category">Basketball</div>
                    <div class="product-name">Premium Basketball</div>
                    <div class="product-price">₱899</div>
                    <button class="btn-add-cart">
                        <i class="fas fa-shopping-cart"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Sample Product 3 -->
            <div class="product-card">
                <div class="product-image">
                    <span class="product-badge">SALE</span>
                    <i class="fas fa-image" style="font-size: 60px; color: #ddd;"></i>
                </div>
                <div class="product-info">
                    <div class="product-category">Volleyball</div>
                    <div class="product-name">Competition Volleyball</div>
                    <div class="product-price">₱749</div>
                    <button class="btn-add-cart">
                        <i class="fas fa-shopping-cart"></i>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Sample Product 4 -->
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-image" style="font-size: 60px; color: #ddd;"></i>
                </div>
                <div class="product-info">
                    <div class="product-category">Fitness</div>
                    <div class="product-name">Yoga Mat Premium</div>
                    <div class="product-price">₱599</div>
                    <button class="btn-add-cart">
                        <i class="fas fa-shopping-cart"></i>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Fast Delivery</h3>
                <p>Quick and reliable shipping to your location</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Authentic Products</h3>
                <p>100% genuine sports equipment guaranteed</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Customer Support</h3>
                <p>Friendly assistance whenever you need help</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Best Prices</h3>
                <p>Quality products at affordable prices</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>