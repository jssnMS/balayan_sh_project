<?php
// footer.php - Modern Footer Component (Optimized for 125% scale)
?>

<style>
    .main-footer {
        background: linear-gradient(180deg, #1a1a1a 0%, #0d0d0d 100%);
        color: white;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
    }

    .main-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6ba932 0%, #5a9028 50%, #6ba932 100%);
        background-size: 200% 100%;
        animation: shimmer 3s linear infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 45px 24px 24px;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 40px;
        margin-bottom: 40px;
    }

    /* Footer Brand Section */
    .footer-brand {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .footer-logo {
        width: 150px;
        margin-bottom: 8px;
        transition: transform 0.3s ease;
    }

    .footer-logo:hover {
        transform: scale(1.05);
    }

    .footer-description {
        color: #b0b0b0;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 12px;
    }

    .footer-contact-info {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #b0b0b0;
        font-size: 13px;
        transition: color 0.3s ease;
    }

    .contact-item i {
        color: #6ba932;
        font-size: 14px;
        width: 18px;
    }

    .contact-item:hover {
        color: #6ba932;
    }

    /* Footer Sections */
    .footer-section {
        display: flex;
        flex-direction: column;
    }

    .footer-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 45px;
        height: 3px;
        background: linear-gradient(90deg, #6ba932 0%, transparent 100%);
    }

    .footer-links {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .footer-link {
        color: #b0b0b0;
        text-decoration: none;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.3s ease;
        position: relative;
        padding-left: 0;
    }

    .footer-link::before {
        content: '›';
        color: #6ba932;
        font-size: 16px;
        font-weight: bold;
        opacity: 0;
        transform: translateX(-8px);
        transition: all 0.3s ease;
    }

    .footer-link:hover {
        color: #6ba932;
        padding-left: 12px;
    }

    .footer-link:hover::before {
        opacity: 1;
        transform: translateX(0);
    }

    /* Social Media Section */
    .social-section {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .social-icons-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .social-icon-box {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .social-icon-box:hover {
        transform: translateY(-4px);
        border-color: #6ba932;
        box-shadow: 0 8px 20px rgba(107, 169, 50, 0.2);
    }

    .social-icon-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .social-icon-box.facebook .social-icon-circle {
        background: linear-gradient(135deg, #1877f2, #0c5ece);
    }

    .social-icon-box.instagram .social-icon-circle {
        background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }

    .social-icon-box.tiktok .social-icon-circle {
        background: linear-gradient(135deg, #000000, #333333);
    }

    .social-icon-box:hover .social-icon-circle {
        transform: scale(1.1) rotate(5deg);
    }

    .social-icon-circle i {
        font-size: 16px;
        color: white;
    }

    .social-label {
        font-size: 12px;
        font-weight: 600;
    }

    /* Footer Bottom */
    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 24px;
        text-align: center;
    }

    .footer-copyright {
        color: #888;
        font-size: 13px;
    }

    .footer-copyright strong {
        color: #6ba932;
        font-weight: 600;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .footer-grid {
            grid-template-columns: 2fr 1fr 1fr;
            gap: 32px;
        }

        .social-section {
            grid-column: 1 / -1;
        }

        .social-icons-grid {
            grid-template-columns: repeat(3, 1fr);
            max-width: 600px;
        }
    }

    @media (max-width: 768px) {
        .footer-container {
            padding: 32px 16px 20px;
        }

        .footer-grid {
            grid-template-columns: 1fr;
            gap: 28px;
            margin-bottom: 28px;
        }

        .footer-brand {
            text-align: center;
            align-items: center;
        }

        .footer-logo {
            width: 130px;
        }

        .footer-contact-info {
            align-items: center;
        }

        .footer-title {
            text-align: center;
        }

        .footer-title::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .footer-links {
            align-items: center;
        }

        .social-icons-grid {
            grid-template-columns: 1fr;
            width: 100%;
        }

        .footer-bottom {
            padding-top: 20px;
        }
    }

    @media (max-width: 576px) {
        .main-footer {
            margin-top: 40px;
        }

        .footer-container {
            padding: 24px 12px 16px;
        }

        .footer-title {
            font-size: 15px;
            margin-bottom: 16px;
        }

        .footer-description,
        .contact-item,
        .footer-link,
        .footer-copyright {
            font-size: 12px;
        }
    }
</style>

<footer class="main-footer">
    <div class="footer-container">
        <!-- Footer Grid -->
        <div class="footer-grid">
            <!-- Brand Section -->
            <div class="footer-brand">
                <p class="footer-description">
                    Your premier destination for quality sports equipment and gear. Empowering athletes and sports enthusiasts across the Philippines.
                </p>
                <div class="footer-contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Balayan Batangas, Calabarzon, Philippines</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>0966 793 3067</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@balayansmashers.com</span>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3 class="footer-title">Quick Links</h3>
                <div class="footer-links">
                    <a href="/balayan_sh/index.php" class="footer-link">Home</a>
                    <a href="/balayan_sh/shop.php" class="footer-link">Shop</a>
                    <a href="/balayan_sh/pages/about.php" class="footer-link">About Us</a>
                    <a href="/balayan_sh/pages/contact.php" class="footer-link">Contact</a>
                </div>
            </div>

            <!-- Customer Service -->
            <div class="footer-section">
                <h3 class="footer-title">Support</h3>
                <div class="footer-links">
                    <a href="/balayan_sh/pages/tracking.php" class="footer-link">Order Tracking</a>
                    <a href="/balayan_sh/pages/payment.php" class="footer-link">Payment Options</a>
                    <!-- <a href="/balayan_sh/return.php" class="footer-link">Return Policy</a> -->
                    <a href="/balayan_sh/pages/terms_of_service.php" class="footer-link">Terms of Service</a>
                    <a href="/balayan_sh/pages/privacy_policy.php" class="footer-link">Privacy Policy</a>
                </div>
            </div>

            <!-- Social Media -->
            <div class="footer-section social-section">
                <h3 class="footer-title">Connect With Us</h3>
                <div class="social-icons-grid">
                    <a href="https://www.facebook.com/people/Balayan-Smashers-Hub/61568764601280/" target="_blank" class="social-icon-box facebook">
                        <div class="social-icon-circle">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <span class="social-label">Facebook</span>
                    </a>
                    <a href="https://www.instagram.com/balayansmashershub?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="social-icon-box instagram">
                        <div class="social-icon-circle">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <span class="social-label">Instagram</span>
                    </a>
                    <a href="https://www.tiktok.com/@balayansmashershub?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon-box tiktok">
                        <div class="social-icon-circle">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <span class="social-label">TikTok</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-copyright">
                © 2025 <strong>Balayan Smashers Hub</strong>. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
// End of footer.php
?>