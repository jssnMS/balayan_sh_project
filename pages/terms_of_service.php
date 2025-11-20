<?php 
$current_page = 'terms';
$page_title = 'Terms of Service - BSH Sports';
include '../includes/header.php'; 
?>

<style>
    /* Hero Section */
    .terms-hero {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        padding: 50px 0;
        position: relative;
        overflow: hidden;
    }

    .terms-hero::before {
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
        margin-bottom: 10px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        animation: fadeInDown 0.8s ease;
    }

    .hero-content p {
        color: rgba(255,255,255,0.95);
        font-size: 1rem;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
        animation: fadeInUp 0.8s ease;
    }

    .last-updated {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        margin-top: 12px;
        backdrop-filter: blur(10px);
    }

    /* Main Content */
    .terms-wrapper {
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        padding: 45px 0;
    }

    .terms-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Intro Box */
    .terms-intro {
        background: white;
        border-radius: 14px;
        padding: 28px 32px;
        margin-bottom: 28px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        border-left: 4px solid #6ba932;
        animation: fadeIn 0.8s ease;
    }

    .terms-intro p {
        color: #555;
        font-size: 0.95rem;
        line-height: 1.7;
        margin: 0;
    }

    /* Section Cards */
    .terms-section {
        background: white;
        border-radius: 14px;
        padding: 32px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        animation: fadeInUp 0.8s ease;
    }

    .terms-section:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .section-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
        border-radius: 50%;
        font-weight: 700;
        font-size: 1rem;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .section-title {
        font-size: 1.3rem;
        color: #2c3e50;
        font-weight: 700;
        margin: 0;
    }

    .section-content {
        color: #555;
        font-size: 0.92rem;
        line-height: 1.8;
    }

    .section-content p {
        margin-bottom: 14px;
    }

    .section-content p:last-child {
        margin-bottom: 0;
    }

    .section-content ul {
        margin: 14px 0;
        padding-left: 24px;
    }

    .section-content li {
        margin-bottom: 8px;
        position: relative;
        padding-left: 8px;
    }

    .section-content li::marker {
        color: #6ba932;
    }

    .section-content strong {
        color: #2c3e50;
        font-weight: 600;
    }

    /* Highlight Box */
    .highlight-box {
        background: linear-gradient(135deg, #fff7ed 0%, #fffbf5 100%);
        border-left: 4px solid #ff9800;
        padding: 16px 20px;
        border-radius: 8px;
        margin: 16px 0;
    }

    .highlight-box p {
        margin: 0;
        color: #555;
        font-size: 0.9rem;
        line-height: 1.7;
    }

    .highlight-box strong {
        color: #e65100;
    }

    /* Contact Box */
    .contact-box {
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 14px;
        padding: 32px;
        text-align: center;
        color: white;
        margin-top: 35px;
        box-shadow: 0 8px 30px rgba(107, 169, 50, 0.3);
    }

    .contact-box h3 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .contact-box p {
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
        .terms-hero {
            padding: 35px 0;
        }

        .hero-content h1 {
            font-size: 1.8rem;
        }

        .hero-content p {
            font-size: 0.95rem;
        }

        .terms-wrapper {
            padding: 32px 0;
        }

        .terms-container {
            padding: 0 16px;
        }

        .terms-intro {
            padding: 20px 24px;
        }

        .terms-section {
            padding: 24px 20px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 1.15rem;
        }

        .contact-box {
            padding: 24px 20px;
            margin-top: 24px;
        }
    }

    @media (max-width: 576px) {
        .hero-content h1 {
            font-size: 1.6rem;
        }

        .hero-content p {
            font-size: 0.9rem;
        }

        .last-updated {
            font-size: 0.8rem;
            padding: 5px 12px;
        }

        .terms-intro {
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .terms-section {
            padding: 20px 16px;
        }

        .section-number {
            width: 30px;
            height: 30px;
            font-size: 0.9rem;
            margin-right: 10px;
        }

        .section-title {
            font-size: 1.05rem;
        }

        .section-content {
            font-size: 0.88rem;
        }

        .contact-box {
            padding: 20px 16px;
        }

        .contact-box h3 {
            font-size: 1.2rem;
        }

        .contact-info {
            gap: 8px;
        }
    }
</style>

<!-- Hero Section -->
<section class="terms-hero">
    <div class="hero-content">
        <h1>Terms of Service</h1>
        <p>Please read these terms carefully before using our services</p>
        <div class="last-updated">
            <i class="fas fa-calendar-alt"></i> Last Updated: November 2024
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="terms-wrapper">
    <div class="terms-container">
        
        <!-- Introduction -->
        <div class="terms-intro">
            <p><strong>Welcome to Balayan Smasher Hub!</strong> These Terms of Service ("Terms") explain the rules for using our website, online shop, and all services we provide. By visiting our store, browsing our website, or buying any product from us, you agree to follow these Terms.</p>
        </div>

        <!-- Section 1 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">1</span>
                <h2 class="section-title">About Balayan Smasher Hub</h2>
            </div>
            <div class="section-content">
                <p>Balayan Smasher Hub is a sports equipment shop located in <strong>Brgy. Calzada, Ermita, Balayan, Batangas</strong>. We sell a wide range of sports products such as badminton gear, basketballs, volleyballs, tennis items, shoes, fitness tools, and other sports accessories. Our goal is to offer quality items at fair prices for athletes and sports enthusiasts of all levels.</p>
                <div class="highlight-box">
                    <p><strong>Important:</strong> By using our services or making a purchase, you confirm that you are at least 18 years old or have permission from a parent or guardian.</p>
                </div>
            </div>
        </section>

        <!-- Section 2 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">2</span>
                <h2 class="section-title">Product Information and Availability</h2>
            </div>
            <div class="section-content">
                <p>We do our best to show correct information about our products, including photos, descriptions, and prices. However, some details may change or may not always be accurate. If we find any mistake, we may correct or update it without notice.</p>
                <p>All items are subject to availability. Some products may be limited, out of stock, or discontinued.</p>
            </div>
        </section>

        <!-- Section 3 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">3</span>
                <h2 class="section-title">Pricing and Payment</h2>
            </div>
            <div class="section-content">
                <p>All prices are in <strong>Philippine Pesos (PHP)</strong>. Prices may change at any time without prior notice.</p>
                <p><strong>We accept the following payment methods:</strong></p>
                <ul>
                    <li>Cash</li>
                    <li>Credit/Debit Cards</li>
                    <li>GCash</li>
                    <li>Bank Transfer</li>
                    <li>Other available payment options in-store or online</li>
                </ul>
                <p>Payment must be completed before the item is released or shipped. We may cancel or refuse an order if we detect suspicious or fraudulent activity.</p>
            </div>
        </section>

        <!-- Section 4 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">4</span>
                <h2 class="section-title">Orders, Delivery, and Pickup</h2>
            </div>
            <div class="section-content">
                <p>Once you place an order, we will provide an estimated delivery or pickup time.</p>
                
                <p><strong>Delivery:</strong><br>
                Delivery fees and shipping times depend on your location and the courier. We are not responsible for delays from couriers, weather conditions, holidays, or other factors beyond our control.</p>
                
                <p><strong>Store Pickup:</strong><br>
                You may pick up your order at our shop during business hours once you receive confirmation that your order is ready.</p>
            </div>
        </section>

        <!-- Section 5 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">5</span>
                <h2 class="section-title">Returns, Exchanges, and Refunds</h2>
            </div>
            <div class="section-content">
                <p>We accept returns or exchanges within <strong>7 days of purchase</strong>, as long as:</p>
                <ul>
                    <li>The item is unused</li>
                    <li>It is in its original packaging</li>
                    <li>You have a valid receipt</li>
                </ul>
                <p>For defective or damaged products, please contact us immediately for inspection.</p>
                <p>Refunds will be processed using the same payment method used during purchase.</p>
                <div class="highlight-box">
                    <p><strong>Note:</strong> Items on sale, discounted, or marked as Final Sale cannot be returned or exchanged.</p>
                </div>
            </div>
        </section>

        <!-- Section 6 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">6</span>
                <h2 class="section-title">Warranty</h2>
            </div>
            <div class="section-content">
                <p>Some products include a manufacturer's warranty. Warranty coverage depends on the brand and product type. Keep your receipt and follow the manufacturer's instructions for warranty claims.</p>
            </div>
        </section>

        <!-- Section 7 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">7</span>
                <h2 class="section-title">Limitation of Liability</h2>
            </div>
            <div class="section-content">
                <p>Balayan Smasher Hub is not responsible for injuries, damages, or losses caused by improper or unsafe use of any product purchased from our shop. Customers are responsible for using all sports equipment correctly and safely.</p>
            </div>
        </section>

        <!-- Section 8 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">8</span>
                <h2 class="section-title">Privacy and Data Protection</h2>
            </div>
            <div class="section-content">
                <p>We value your privacy. Any personal information you share (name, address, phone number, etc.) is used only for orders, delivery, and communication. We do not sell or give your information to third parties without your consent.</p>
                <p>For more details, please read our full <a href="privacy.php" style="color: #6ba932; font-weight: 600;">Privacy Policy</a>.</p>
            </div>
        </section>

        <!-- Section 9 -->
        <section class="terms-section">
            <div class="section-header">
                <span class="section-number">9</span>
                <h2 class="section-title">Changes to the Terms</h2>
            </div>
            <div class="section-content">
                <p>Balayan Smasher Hub may update or change these Terms at any time without prior notice. Changes take effect as soon as they are posted online or displayed in-store.</p>
            </div>
        </section>

        <!-- Contact Section -->
        <div class="contact-box">
            <h3>Questions About Our Terms?</h3>
            <p>If you have any questions or concerns about these Terms of Service, please don't hesitate to contact us.</p>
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