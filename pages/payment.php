<?php 
$current_page = 'payment';
$page_title = 'Payment Options - BSH Sports';
include '../includes/header.php'; 
?>

<style>
    /* Hero Section */
    .payment-hero {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        padding: 50px 0;
        position: relative;
        overflow: hidden;
    }

    .payment-hero::before {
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
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .hero-content h1 {
        color: white;
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        animation: fadeInDown 0.8s ease;
    }

    .hero-content p {
        color: rgba(255,255,255,0.95);
        font-size: 1.05rem;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
        animation: fadeInUp 0.8s ease;
    }

    /* Main Content */
    .payment-wrapper {
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        padding: 45px 0;
    }

    .payment-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Intro Section */
    .payment-intro {
        text-align: center;
        margin-bottom: 40px;
        animation: fadeIn 0.8s ease;
    }

    .payment-intro h2 {
        font-size: 1.8rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .intro-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 8px 24px rgba(107, 169, 50, 0.3);
    }

    .intro-icon i {
        font-size: 32px;
        color: white;
    }

    /* Payment Methods Grid */
    .payment-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .payment-card {
        background: white;
        border-radius: 14px;
        padding: 28px 24px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        animation: fadeInUp 0.8s ease;
        position: relative;
        overflow: hidden;
    }

    .payment-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6ba932 0%, #5a9028 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .payment-card:hover {
        transform: translateY(-6px);
        border-color: #6ba932;
        box-shadow: 0 10px 30px rgba(107, 169, 50, 0.15);
    }

    .payment-card:hover::before {
        transform: scaleX(1);
    }

    .payment-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        transition: all 0.3s ease;
    }

    .payment-card:hover .payment-icon {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        transform: scale(1.1) rotate(5deg);
    }

    .payment-icon i {
        font-size: 26px;
        color: #6ba932;
        transition: color 0.3s ease;
    }

    .payment-card:hover .payment-icon i {
        color: white;
    }

    .payment-card h3 {
        font-size: 1.1rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .payment-card p {
        font-size: 0.85rem;
        color: #666;
        line-height: 1.5;
        margin: 0;
    }

    /* Info Sections */
    .info-section {
        background: white;
        border-radius: 14px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        animation: fadeIn 1s ease;
    }

    .section-title {
        font-size: 1.5rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: #6ba932;
        font-size: 1.3rem;
    }

    .info-content {
        color: #555;
        font-size: 0.92rem;
        line-height: 1.8;
    }

    .info-content p {
        margin-bottom: 14px;
    }

    .info-content ul {
        margin: 14px 0;
        padding-left: 24px;
    }

    .info-content li {
        margin-bottom: 10px;
        position: relative;
        padding-left: 8px;
    }

    .info-content li::marker {
        color: #6ba932;
    }

    /* Feature Boxes */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 24px;
    }

    .feature-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        gap: 16px;
        align-items: flex-start;
        transition: all 0.3s ease;
        border-left: 4px solid #6ba932;
    }

    .feature-box:hover {
        background: white;
        box-shadow: 0 4px 16px rgba(107, 169, 50, 0.12);
        transform: translateX(5px);
    }

    .feature-box-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .feature-box-icon i {
        font-size: 20px;
        color: white;
    }

    .feature-box-content h4 {
        font-size: 1rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .feature-box-content p {
        font-size: 0.88rem;
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    /* Help Box */
    .help-box {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 14px;
        padding: 32px;
        text-align: center;
        color: white;
        margin-top: 35px;
        box-shadow: 0 8px 30px rgba(107, 169, 50, 0.3);
    }

    .help-box h3 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .help-box p {
        font-size: 0.95rem;
        margin-bottom: 20px;
        opacity: 0.95;
    }

    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
        margin-top: 16px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .contact-item i {
        width: 20px;
        text-align: center;
    }

    /* Animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .payment-hero {
            padding: 35px 0;
        }

        .hero-content h1 {
            font-size: 1.8rem;
        }

        .hero-content p {
            font-size: 0.95rem;
        }

        .payment-wrapper {
            padding: 32px 0;
        }

        .payment-container {
            padding: 0 16px;
        }

        .payment-intro h2 {
            font-size: 1.5rem;
        }

        .payment-grid {
            gap: 16px;
        }

        .payment-card {
            padding: 24px 20px;
        }

        .info-section {
            padding: 24px 20px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.3rem;
        }

        .help-box {
            padding: 24px 20px;
            margin-top: 24px;
        }
    }

    @media (max-width: 576px) {
        .hero-content h1 {
            font-size: 1.6rem;
        }

        .payment-intro {
            margin-bottom: 28px;
        }

        .intro-icon {
            width: 60px;
            height: 60px;
        }

        .intro-icon i {
            font-size: 28px;
        }

        .payment-card {
            padding: 20px 16px;
        }

        .payment-icon {
            width: 52px;
            height: 52px;
        }

        .payment-icon i {
            font-size: 22px;
        }

        .info-section {
            padding: 20px 16px;
        }

        .section-title {
            font-size: 1.2rem;
            gap: 10px;
        }

        .features-grid {
            gap: 16px;
        }

        .feature-box {
            padding: 16px;
        }

        .help-box {
            padding: 20px 16px;
        }

        .help-box h3 {
            font-size: 1.2rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="payment-hero">
    <div class="hero-content">
        <h1>Payment Options</h1>
        <p>We want to make buying your sports equipment fast, simple, and convenient.</p>
    </div>
</section>

<!-- Main Content -->
<div class="payment-wrapper">
    <div class="payment-container">
        
        <!-- Intro Section -->
        <div class="payment-intro">
            <div class="intro-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h2>Accepted Payment Options</h2>
        </div>

        <!-- Payment Methods Grid -->
        <div class="payment-grid">
            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Cash</h3>
                <p>Pay with cash for in-store purchases or cash on delivery</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>GCash</h3>
                <p>Quick and secure mobile payment via GCash</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-university"></i>
                </div>
                <h3>Bank Transfer</h3>
                <p>BPI, BDO, or other available banks</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3>Credit/Debit Cards</h3>
                <p>Visa, Mastercard, JCB, American Express</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3>E-Wallets</h3>
                <p>GCash, Maya, and other supported platforms</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-link"></i>
                </div>
                <h3>Payment Links</h3>
                <p>Sent through our official page or contact number</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-store"></i>
                </div>
                <h3>Cash on Pickup</h3>
                <p>Pay when you collect your order from the shop</p>
            </div>

            <div class="payment-card">
                <div class="payment-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Cash on Delivery</h3>
                <p>Available for selected areas only</p>
            </div>
        </div>

        <!-- Online Orders Section -->
        <section class="info-section">
            <h2 class="section-title">
                <i class="fas fa-laptop"></i>
                Online Orders
            </h2>
            <div class="info-content">
                <p><strong>For online purchases, customers may choose from:</strong></p>
                <ul>
                    <li><strong>GCash</strong> – Fast and convenient mobile payment</li>
                    <li><strong>Bank Transfer</strong> – Direct bank-to-bank payment</li>
                    <li><strong>E-Wallets</strong> – Various digital wallet options</li>
                    <li><strong>Payment Links</strong> – Secure payment links sent directly to you</li>
                </ul>
                <p><strong>We will confirm your payment before we process the order.</strong></p>
            </div>
        </section>

        <!-- Faster Checkout Section -->
        <section class="info-section">
            <h2 class="section-title">
                <i class="fas fa-bolt"></i>
                Faster Checkout
            </h2>
            <div class="info-content">
                <p>Customers who order regularly may save their preferred payment method or send proof of payment directly for quicker processing.</p>
            </div>

            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-box-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="feature-box-content">
                        <h4>Secure Payments</h4>
                        <p>All transactions are protected and verified for your safety</p>
                    </div>
                </div>

                <div class="feature-box">
                    <div class="feature-box-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="feature-box-content">
                        <h4>Quick Processing</h4>
                        <p>Orders are processed immediately after payment confirmation</p>
                    </div>
                </div>

                <div class="feature-box">
                    <div class="feature-box-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-box-content">
                        <h4>Data Protection</h4>
                        <p>We never store sensitive card or bank information</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Help Section -->
        <div class="help-box">
            <h3>Need Help with Payment?</h3>
            <p>If you have any questions about payment methods or need assistance, feel free to contact us.</p>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>0966 793 3067</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@balayansmashers.com</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Brgy. Calzada, Ermita, Balayan, Batangas</span>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>