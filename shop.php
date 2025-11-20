<?php 
$current_page = 'shop';
$page_title = 'Shop - BSH Sports';
include 'includes/header.php'; 
?>

<style>
    /* Page Header */
    .shop-header {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        padding: 45px 0;
        position: relative;
        overflow: hidden;
    }

    .shop-header::before {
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

    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .header-content h1 {
        color: white;
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .header-content p {
        color: rgba(255,255,255,0.95);
        font-size: 1rem;
    }

    /* Main Shop Section */
    .shop-section {
        padding: 45px 0;
        background: #f8f9fa;
    }

    .shop-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .shop-layout {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 24px;
    }

    /* Sidebar */
    .shop-sidebar {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        height: fit-content;
        position: sticky;
        top: 90px;
    }

    .sidebar-section {
        margin-bottom: 28px;
    }

    .sidebar-section:last-child {
        margin-bottom: 0;
    }

    .sidebar-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sidebar-title i {
        color: #6ba932;
        font-size: 1rem;
    }

    /* Search Box */
    .search-box {
        position: relative;
        margin-bottom: 24px;
    }

    .search-input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #6ba932;
        box-shadow: 0 0 0 3px rgba(107, 169, 50, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 14px;
    }

    /* Category List */
    .category-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .category-item {
        padding: 10px 12px;
        margin-bottom: 6px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
        color: #555;
    }

    .category-item:hover,
    .category-item.active {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
    }

    .category-item i {
        font-size: 16px;
    }

    /* Price Range */
    .price-inputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 12px;
    }

    .price-input {
        padding: 8px 10px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.85rem;
        text-align: center;
    }

    .price-input:focus {
        outline: none;
        border-color: #6ba932;
    }

    .apply-filter-btn {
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
    }

    .apply-filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(107, 169, 50, 0.3);
    }

    /* Main Content */
    .shop-main {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    /* Toolbar */
    .shop-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f0f0f0;
        flex-wrap: wrap;
        gap: 12px;
    }

    .results-info {
        color: #666;
        font-size: 0.9rem;
    }

    .results-info strong {
        color: #6ba932;
        font-weight: 700;
    }

    .sort-select {
        padding: 8px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .sort-select:focus {
        outline: none;
        border-color: #6ba932;
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        border-color: #6ba932;
    }

    .product-image {
        width: 100%;
        height: 180px;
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
        font-size: 0.7rem;
        font-weight: 700;
    }

    .product-badge.new {
        background: #4caf50;
    }

    .product-badge.sale {
        background: #ff9800;
    }

    .product-info {
        padding: 14px;
    }

    .product-category {
        color: #6ba932;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .product-name {
        font-size: 0.95rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 8px;
    }

    .stars {
        color: #ffc107;
        font-size: 0.75rem;
    }

    .rating-text {
        color: #999;
        font-size: 0.75rem;
    }

    .product-price {
        font-size: 1.2rem;
        color: #6ba932;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .price-old {
        text-decoration: line-through;
        color: #999;
        font-size: 0.9rem;
        margin-left: 6px;
        font-weight: 400;
    }

    .btn-add-cart {
        width: 100%;
        padding: 9px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.85rem;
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

    /* Mobile Toggle */
    .filter-toggle {
        display: none;
        width: 100%;
        padding: 12px;
        background: #6ba932;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 20px;
        gap: 8px;
        align-items: center;
        justify-content: center;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .shop-layout {
            grid-template-columns: 1fr;
        }

        .shop-sidebar {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1000;
            background: white;
            border-radius: 0;
            padding: 20px;
            overflow-y: auto;
        }

        .shop-sidebar.active {
            display: block;
        }

        .filter-toggle {
            display: flex;
        }

        .close-filters {
            display: block;
            width: 100%;
            padding: 10px;
            background: #ff4444;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 20px;
            cursor: pointer;
        }
    }

    @media (max-width: 768px) {
        .shop-header {
            padding: 32px 0;
        }

        .header-content h1 {
            font-size: 1.8rem;
        }

        .shop-section {
            padding: 32px 0;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
        }

        .product-image {
            height: 140px;
        }
    }

    @media (max-width: 576px) {
        .header-content h1 {
            font-size: 1.6rem;
        }

        .shop-toolbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .products-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }
</style>

<!-- Shop Header -->
<section class="shop-header">
    <div class="header-content">
        <h1>Shop All Products</h1>
        <p>Find the perfect sports equipment for your game</p>
    </div>
</section>

<!-- Shop Section -->
<section class="shop-section">
    <div class="shop-container">
        
        <!-- Mobile Filter Toggle -->
        <button class="filter-toggle" onclick="toggleFilters()">
            <i class="fas fa-filter"></i>
            Show Filters
        </button>

        <div class="shop-layout">
            <!-- Sidebar -->
            <aside class="shop-sidebar" id="shopSidebar">
                <button class="close-filters" onclick="toggleFilters()" style="display: none;">
                    <i class="fas fa-times"></i> Close Filters
                </button>

                <!-- Search -->
                <div class="search-box">
                    <input type="text" class="search-input" placeholder="Search products...">
                    <i class="fas fa-search search-icon"></i>
                </div>

                <!-- Categories -->
                <div class="sidebar-section">
                    <h3 class="sidebar-title">
                        <i class="fas fa-th-large"></i>
                        Categories
                    </h3>
                    <ul class="category-list">
                        <li class="category-item active">
                            <i class="fas fa-border-all"></i>
                            All Products
                        </li>
                        <li class="category-item">
                            <i class="fas fa-shuttlecock"></i>
                            Badminton
                        </li>
                        <li class="category-item">
                            <i class="fas fa-basketball-ball"></i>
                            Basketball
                        </li>
                        <li class="category-item">
                            <i class="fas fa-volleyball-ball"></i>
                            Volleyball
                        </li>
                        <li class="category-item">
                            <i class="fas fa-table-tennis"></i>
                            Tennis
                        </li>
                        <li class="category-item">
                            <i class="fas fa-dumbbell"></i>
                            Fitness
                        </li>
                        <li class="category-item">
                            <i class="fas fa-shoe-prints"></i>
                            Sports Shoes
                        </li>
                    </ul>
                </div>

                <!-- Price Range -->
                <div class="sidebar-section">
                    <h3 class="sidebar-title">
                        <i class="fas fa-tag"></i>
                        Price Range
                    </h3>
                    <div class="price-inputs">
                        <input type="number" class="price-input" placeholder="Min" min="0">
                        <input type="number" class="price-input" placeholder="Max" min="0">
                    </div>
                    <button class="apply-filter-btn">Apply Filter</button>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="shop-main">
                <!-- Toolbar -->
                <div class="shop-toolbar">
                    <div class="results-info">
                        Showing <strong>1-12</strong> of <strong>48</strong> results
                    </div>
                    <select class="sort-select">
                        <option>Sort by: Featured</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest First</option>
                        <option>Best Selling</option>
                    </select>
                </div>

                <!-- Products Grid -->
                <div class="products-grid">
                    <!-- Sample Products -->
                    <?php for($i = 1; $i <= 12; $i++): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if($i % 3 == 0): ?>
                                <span class="product-badge new">NEW</span>
                            <?php elseif($i % 2 == 0): ?>
                                <span class="product-badge sale">SALE</span>
                            <?php endif; ?>
                            <i class="fas fa-image" style="font-size: 50px; color: #ddd;"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-category">
                                <?php 
                                    $categories = ['Badminton', 'Basketball', 'Volleyball', 'Tennis', 'Fitness', 'Shoes'];
                                    echo $categories[array_rand($categories)];
                                ?>
                            </div>
                            <div class="product-name">Premium Sports Equipment Item <?php echo $i; ?></div>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <span class="rating-text">(4.0)</span>
                            </div>
                            <div class="product-price">
                                ₱<?php echo number_format(rand(500, 2000), 0); ?>
                                <?php if($i % 2 == 0): ?>
                                    <span class="price-old">₱<?php echo number_format(rand(2100, 3000), 0); ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="btn-add-cart">
                                <i class="fas fa-shopping-cart"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </main>
        </div>
    </div>
</section>

<script>
function toggleFilters() {
    const sidebar = document.getElementById('shopSidebar');
    const closeBtn = sidebar.querySelector('.close-filters');
    
    sidebar.classList.toggle('active');
    
    if (sidebar.classList.contains('active')) {
        closeBtn.style.display = 'block';
        document.body.style.overflow = 'hidden';
    } else {
        closeBtn.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Category filter
document.querySelectorAll('.category-item').forEach(item => {
    item.addEventListener('click', function() {
        document.querySelectorAll('.category-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

<?php include 'includes/footer.php'; ?>