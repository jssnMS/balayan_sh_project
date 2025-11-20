<?php 
$current_page = 'contact';
include '../includes/header.php'; 
?>

<style>
    .contact-wrapper {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 180px);
        padding: 45px 16px;
    }

    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .contact-intro {
        text-align: center;
        margin-bottom: 40px;
        animation: fadeInDown 0.8s ease;
    }

    .contact-intro h1 {
        font-size: 2rem;
        color: #2c3e50;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .contact-intro p {
        font-size: 1rem;
        color: #546e7a;
        max-width: 600px;
        margin: 0 auto;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .contact-card {
        background: white;
        border-radius: 14px;
        padding: 32px 24px;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        animation: fadeInUp 0.8s ease;
        position: relative;
        overflow: hidden;
    }

    .contact-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .contact-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(107, 169, 50, 0.2);
    }

    .contact-card:hover::before {
        transform: scaleX(1);
    }

    .contact-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .contact-card:hover .contact-icon {
        transform: rotate(360deg) scale(1.1);
    }

    .contact-icon i {
        font-size: 30px;
        color: white;
    }

    .contact-card h3 {
        font-size: 1.25rem;
        color: #2c3e50;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .contact-details {
        color: #546e7a;
        line-height: 1.7;
    }

    .contact-details p {
        margin: 7px 0;
        font-size: 0.9rem;
    }

    .phone-number {
        font-size: 1.15rem;
        font-weight: 700;
        color: #6ba932;
        margin: 12px 0;
        display: block;
    }

    .address-text {
        font-size: 0.95rem;
        color: #2c3e50;
        font-weight: 500;
        line-height: 1.6;
    }

    .contact-map {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        animation: fadeIn 1s ease;
    }

    .contact-map h3 {
        font-size: 1.3rem;
        color: #2c3e50;
        margin-bottom: 16px;
        text-align: center;
        font-weight: 600;
    }

    .map-placeholder {
        width: 100%;
        height: 350px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @media (max-width: 768px) {
        .contact-wrapper {
            padding: 32px 12px;
        }

        .contact-intro h1 {
            font-size: 1.75rem;
        }

        .contact-intro p {
            font-size: 0.95rem;
        }

        .contact-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .contact-card {
            padding: 24px 16px;
        }

        .contact-icon {
            width: 60px;
            height: 60px;
        }

        .contact-icon i {
            font-size: 26px;
        }

        .contact-card h3 {
            font-size: 1.15rem;
        }

        .map-placeholder {
            height: 280px;
        }
    }

    @media (max-width: 576px) {
        .contact-wrapper {
            padding: 24px 10px;
        }

        .contact-intro {
            margin-bottom: 28px;
        }

        .contact-intro h1 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .contact-intro p {
            font-size: 0.9rem;
        }

        .contact-card {
            padding: 20px 14px;
        }

        .contact-icon {
            width: 55px;
            height: 55px;
            margin-bottom: 16px;
        }

        .contact-icon i {
            font-size: 24px;
        }

        .contact-card h3 {
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .contact-details p {
            font-size: 0.85rem;
        }

        .phone-number {
            font-size: 1.05rem;
            margin: 10px 0;
        }

        .contact-map {
            padding: 20px;
        }

        .contact-map h3 {
            font-size: 1.15rem;
            margin-bottom: 14px;
        }

        .map-placeholder {
            height: 250px;
            font-size: 1rem;
        }
    }
</style>

<div class="contact-wrapper">
    <div class="contact-container">
        <!-- Introduction Section -->
        <div class="contact-intro">
            <h1>Get In Touch With Us</h1>
            <p>Have questions? We're here to help! Reach out to us through any of the channels below.</p>
        </div>

        <!-- Contact Cards Grid -->
        <div class="contact-grid">
            <!-- Email Contact -->
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Send Us a Message</h3>
                <div class="contact-details">
                    <p>We're available to chat</p>
                    <p><strong>9:00 AM – 6:00 PM</strong></p>
                    <p>Monday to Sunday</p>
                </div>
            </div>

            <!-- Phone Contact -->
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Call Us</h3>
                <div class="contact-details">
                    <span class="phone-number">0966 793 3067</span>
                    <p><strong>Products & Orders:</strong></p>
                    <p>9:00 AM – 6:00 PM, Mon-Sun</p>
                    <p style="margin-top: 8px;"><strong>General Questions:</strong></p>
                    <p>9:00 AM – 6:00 PM, Mon-Sat</p>
                </div>
            </div>

            <!-- Location Contact -->
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Visit Our Store</h3>
                <div class="contact-details">
                    <p class="address-text">
                        Brgy. Calzada, Ermita<br>
                        Balayan, Batangas<br>
                        Philippines
                    </p>
                    <p style="margin-top: 12px; color: #6ba932; font-weight: 600;">
                        <i class="fas fa-clock"></i> Open Daily
                    </p>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="contact-map">
            <h3><i class="fas fa-location-arrow"></i> Find Us Here</h3>
            <div class="map-placeholder">
                <i class="fas fa-map-marked-alt" style="font-size: 2.5rem;"></i>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>