<?php
$current_page = 'tracking';
$page_title = 'Order Tracking - BSH Sports';
include '../includes/header.php';
?>

<style>
    .tracking-hero {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        padding: 45px 0;
        position: relative;
        overflow: hidden;
        display: none;
    }

    .tracking-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.05)"/></svg>');
        background-size: 40px 40px;
        opacity: 0.3;
    }

    .tracking-hero-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .tracking-hero h1 {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .tracking-hero p {
        color: rgba(255,255,255,0.95);
        font-size: 1rem;
        margin-bottom: 0;
    }

    .tracking-section {
        padding: 45px 0;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        min-height: calc(100vh - 180px);
        display: flex;
        align-items: center;
    }

    .tracking-container {
        max-width: 650px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .tracking-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        padding: 40px;
        position: relative;
        overflow: hidden;
    }

    .tracking-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #6ba932 0%, #5a9028 100%);
    }

    .tracking-icon {
        width: 85px;
        height: 85px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        box-shadow: 0 8px 24px rgba(107, 169, 50, 0.3);
    }


    .tracking-title {
        text-align: center;
        font-size: 1.6rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 12px;
    }

    .tracking-subtitle {
        text-align: center;
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 32px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.9rem;
        letter-spacing: 0.2px;
    }

    .form-label i {
        color: #6ba932;
        margin-right: 7px;
    }

    .form-input {
        width: 100%;
        padding: 13px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
        outline: none;
    }

    .form-input:focus {
        border-color: #6ba932;
        background: white;
        box-shadow: 0 0 0 3px rgba(107, 169, 50, 0.1);
    }

    .form-input::placeholder {
        color: #aaa;
    }

    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 8px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        box-shadow: 0 4px 16px rgba(107, 169, 50, 0.3);
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(107, 169, 50, 0.4);
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    .submit-btn i {
        margin-right: 8px;
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 28px 0;
        color: #999;
        font-size: 0.85rem;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e0e0e0;
    }

    .divider span {
        padding: 0 12px;
        font-weight: 600;
    }

    .sign-in-link {
        text-align: center;
        margin-top: 20px;
    }

    .sign-in-link p {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    .sign-in-link a {
        color: #6ba932;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .sign-in-link a:hover {
        color: #5a9028;
        text-decoration: underline;
    }

    .info-boxes {
        display: none;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 45px;
    }

    .info-box {
        background: white;
        padding: 24px 20px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .info-box:hover {
        transform: translateY(-4px);
        border-color: #6ba932;
        box-shadow: 0 8px 24px rgba(107, 169, 50, 0.15);
    }

    .info-box-icon {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .info-box-icon i {
        font-size: 20px;
        color: white;
    }

    .info-box h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
    }

    .info-box p {
        font-size: 0.85rem;
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .tracking-section {
            padding: 32px 0;
            min-height: auto;
        }

        .tracking-container {
            padding: 0 16px;
        }

        .tracking-card {
            padding: 28px 20px;
            border-radius: 14px;
        }

        .tracking-icon {
            width: 75px;
            height: 75px;
            margin-bottom: 20px;
        }

        .tracking-title {
            font-size: 1.4rem;
        }

        .tracking-subtitle {
            font-size: 0.9rem;
            margin-bottom: 24px;
        }
    }

    @media (max-width: 576px) {
        .tracking-section {
            padding: 24px 0;
        }

        .tracking-container {
            padding: 0 12px;
        }

        .tracking-card {
            padding: 24px 16px;
        }

        .tracking-icon {
            width: 70px;
            height: 70px;
        }

        .tracking-title {
            font-size: 1.25rem;
        }

        .tracking-subtitle {
            font-size: 0.85rem;
        }

        .form-input {
            padding: 11px 14px;
            font-size: 0.9rem;
        }

        .submit-btn {
            padding: 13px;
            font-size: 0.95rem;
        }

        .form-label {
            font-size: 0.85rem;
        }
    }
</style>

<!-- Tracking Form Section -->
<section class="tracking-section">
    <div class="tracking-container">
        <!-- Main Tracking Card -->
        <div class="tracking-card">
            
            <h2 class="tracking-title">View or Manage Your Order</h2>
            <p class="tracking-subtitle">
                To check the status of your order, or to start a return,<br>
                please enter your order number and email address.
            </p>

            <form id="trackingForm" method="POST" action="tracking_result.php">
                <div class="form-group">
                    <label class="form-label" for="orderNumber">
                        <i class="fas fa-receipt"></i>
                        Order Number
                    </label>
                    <input 
                        type="text" 
                        class="form-input" 
                        id="orderNumber" 
                        name="order_number"
                        placeholder="e.g., BSH-2025-001234"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="emailAddress">
                        <i class="fas fa-envelope"></i>
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        class="form-input" 
                        id="emailAddress" 
                        name="email"
                        placeholder="e.g., yourname@example.com"
                        required
                    >
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-search"></i>
                    Track Order
                </button>
            </form>

            <div class="divider">
                <span>OR</span>
            </div>

            <div class="sign-in-link">
                <p>Already a member? <a href="/balayan_sh/login.php">Sign in</a> to view your orders</p>
            </div>
        </div>
    </div>
</section>

<script>
    // Form validation and enhancement
    document.getElementById('trackingForm').addEventListener('submit', function(e) {
        const orderNumber = document.getElementById('orderNumber').value.trim();
        const email = document.getElementById('emailAddress').value.trim();

        if (!orderNumber || !email) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }

        // Optional: Add loading state to button
        const submitBtn = this.querySelector('.submit-btn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Tracking...';
        submitBtn.disabled = true;
    });
</script>

<?php include '../includes/footer.php'; ?>