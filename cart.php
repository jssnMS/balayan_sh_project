<?php 
session_start();
$current_page = 'cart';
$page_title = 'Shopping Cart - BSH Sports';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);

include 'includes/header.php'; 

// Sample cart data (replace with actual database query)
$cart_items = [];
$cart_total = 0;

if ($is_logged_in && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Sample cart items for demonstration
    $cart_items = [
        [
            'id' => 1,
            'name' => 'Professional Badminton Racket',
            'category' => 'Badminton',
            'price' => 1299,
            'quantity' => 2,
            'image' => 'placeholder.jpg'
        ],
        [
            'id' => 2,
            'name' => 'Premium Basketball',
            'category' => 'Basketball',
            'price' => 899,
            'quantity' => 1,
            'image' => 'placeholder.jpg'
        ]
    ];
    
    // Calculate total
    foreach ($cart_items as $item) {
        $cart_total += $item['price'] * $item['quantity'];
    }
}
?>

<style>
    /* Page Header */
    .cart-header {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        padding: 45px 0;
        position: relative;
        overflow: hidden;
    }

    .cart-header::before {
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
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .header-content p {
        color: rgba(255,255,255,0.95);
        font-size: 1rem;
    }

    .cart-count {
        background: white;
        color: #6ba932;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 1rem;
        font-weight: 700;
    }

    /* Main Section */
    .cart-section {
        padding: 45px 0;
        background: #f8f9fa;
        min-height: calc(100vh - 200px);
    }

    .cart-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Empty Cart / Login Required */
    .empty-cart {
        background: white;
        border-radius: 14px;
        padding: 50px 40px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
    }

    .empty-icon i {
        font-size: 45px;
        color: #999;
    }

    .empty-cart h2 {
        font-size: 1.6rem;
        color: #2c3e50;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .empty-cart p {
        color: #666;
        font-size: 1rem;
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .btn-action {
        padding: 13px 28px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(107, 169, 50, 0.3);
        color: white;
    }

    /* Cart Layout */
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
    }

    /* Cart Items */
    .cart-items {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .cart-items-header {
        font-size: 1.3rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cart-items-header i {
        color: #6ba932;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 100px 1fr auto;
        gap: 16px;
        padding: 16px;
        background: #f8f9fa;
        border-radius: 12px;
        margin-bottom: 16px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .cart-item:hover {
        background: white;
        border-color: #6ba932;
        box-shadow: 0 4px 12px rgba(107, 169, 50, 0.1);
    }

    .item-image {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .item-image i {
        font-size: 40px;
        color: #ddd;
    }

    .item-details {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .item-category {
        color: #6ba932;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .item-name {
        font-size: 1.05rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .item-price {
        font-size: 1.15rem;
        color: #6ba932;
        font-weight: 700;
    }

    .item-actions {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-end;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 8px;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 4px;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        background: #f8f9fa;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        font-weight: 700;
    }

    .qty-btn:hover {
        background: #6ba932;
        color: white;
    }

    .qty-input {
        width: 40px;
        text-align: center;
        border: none;
        font-weight: 700;
        color: #2c3e50;
        font-size: 0.95rem;
    }

    .remove-btn {
        background: transparent;
        border: none;
        color: #ff4444;
        cursor: pointer;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: all 0.3s ease;
        padding: 6px 10px;
        border-radius: 6px;
    }

    .remove-btn:hover {
        background: #fff5f5;
        color: #cc0000;
    }

    /* Order Summary */
    .order-summary {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        height: fit-content;
        position: sticky;
        top: 90px;
    }

    .summary-header {
        font-size: 1.3rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .summary-header i {
        color: #6ba932;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.95rem;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-label {
        color: #666;
    }

    .summary-value {
        color: #2c3e50;
        font-weight: 600;
    }

    .summary-total {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 2px solid #6ba932;
    }

    .summary-total .summary-label {
        font-size: 1.1rem;
        color: #2c3e50;
        font-weight: 700;
    }

    .summary-total .summary-value {
        font-size: 1.5rem;
        color: #6ba932;
        font-weight: 700;
    }

    .checkout-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(107, 169, 50, 0.4);
    }

    .continue-shopping {
        display: block;
        text-align: center;
        color: #6ba932;
        text-decoration: none;
        font-weight: 600;
        margin-top: 16px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .continue-shopping:hover {
        color: #5a9028;
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }

        .order-summary {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .cart-header {
            padding: 32px 0;
        }

        .header-content h1 {
            font-size: 1.8rem;
            flex-direction: column;
            gap: 8px;
        }

        .cart-section {
            padding: 32px 0;
        }

        .cart-items,
        .order-summary {
            padding: 20px;
        }

        .cart-item {
            grid-template-columns: 80px 1fr;
            gap: 12px;
        }

        .item-image {
            width: 80px;
            height: 80px;
        }

        .item-actions {
            grid-column: 1 / -1;
            flex-direction: row;
            justify-content: space-between;
            margin-top: 12px;
        }

        .empty-cart {
            padding: 35px 25px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
        }

        .empty-icon i {
            font-size: 35px;
        }
    }

    @media (max-width: 576px) {
        .header-content h1 {
            font-size: 1.6rem;
        }

        .cart-items-header,
        .summary-header {
            font-size: 1.15rem;
        }

        .item-name {
            font-size: 0.95rem;
        }

        .item-price {
            font-size: 1rem;
        }
    }
</style>

<!-- Cart Header -->
<section class="cart-header">
    <div class="header-content">
        <h1>
            <i class="fas fa-shopping-cart"></i>
            Shopping Cart
            <?php if ($is_logged_in && count($cart_items) > 0): ?>
                <span class="cart-count"><?php echo count($cart_items); ?> items</span>
            <?php endif; ?>
        </h1>
        <p>Review your items before checkout</p>
    </div>
</section>

<!-- Cart Section -->
<section class="cart-section">
    <div class="cart-container">
        
        <?php if (!$is_logged_in): ?>
            <!-- Login Required -->
            <div class="empty-cart">
                <div class="empty-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h2>Login Required</h2>
                <p>Please sign in to view your shopping cart and proceed with checkout.</p>
                <a href="login.php" class="btn-action">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </a>
                <p style="margin-top: 16px; font-size: 0.9rem;">
                    Don't have an account? 
                    <a href="register.php" style="color: #6ba932; font-weight: 600; text-decoration: none;">Create one here</a>
                </p>
            </div>
            
        <?php elseif (empty($cart_items)): ?>
            <!-- Empty Cart -->
            <div class="empty-cart">
                <div class="empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Your Cart is Empty</h2>
                <p>Looks like you haven't added any items to your cart yet. Start shopping to find amazing sports equipment!</p>
                <a href="shop.php" class="btn-action">
                    <i class="fas fa-shopping-bag"></i>
                    Start Shopping
                </a>
            </div>
            
        <?php else: ?>
            <!-- Cart with Items -->
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items">
                    <h2 class="cart-items-header">
                        <i class="fas fa-box-open"></i>
                        Your Items
                    </h2>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="item-details">
                                <div class="item-category"><?php echo $item['category']; ?></div>
                                <div class="item-name"><?php echo $item['name']; ?></div>
                                <div class="item-price">₱<?php echo number_format($item['price'], 2); ?></div>
                            </div>
                            <div class="item-actions">
                                <div class="quantity-control">
                                    <button class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" class="qty-input" value="<?php echo $item['quantity']; ?>" readonly>
                                    <button class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="remove-btn" onclick="removeItem(<?php echo $item['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                    Remove
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h2 class="summary-header">
                        <i class="fas fa-receipt"></i>
                        Order Summary
                    </h2>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">₱<?php echo number_format($cart_total, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value">₱100.00</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Tax (12%)</span>
                        <span class="summary-value">₱<?php echo number_format($cart_total * 0.12, 2); ?></span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span class="summary-label">Total</span>
                        <span class="summary-value">₱<?php echo number_format($cart_total + 100 + ($cart_total * 0.12), 2); ?></span>
                    </div>
                    
                    <button class="checkout-btn" onclick="proceedToCheckout()">
                        <i class="fas fa-lock"></i>
                        Proceed to Checkout
                    </button>
                    
                    <a href="shop.php" class="continue-shopping">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
        
    </div>
</section>

<script>
function updateQuantity(itemId, change) {
    // Add AJAX call to update quantity
    console.log('Update item ' + itemId + ' by ' + change);
    
    // Example: Send to server
    // fetch('process/update_cart.php', {
    //     method: 'POST',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify({ item_id: itemId, change: change })
    // }).then(() => location.reload());
    
    // For now, just reload page
    alert('Quantity update functionality will be implemented with cart backend.');
}

function removeItem(itemId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        // Add AJAX call to remove item
        console.log('Remove item ' + itemId);
        
        // Example: Send to server
        // fetch('process/remove_from_cart.php', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ item_id: itemId })
        // }).then(() => location.reload());
        
        alert('Item removal functionality will be implemented with cart backend.');
    }
}

function proceedToCheckout() {
    window.location.href = 'checkout.php';
}
</script>

<?php include 'includes/footer.php'; ?>