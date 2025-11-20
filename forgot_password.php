<?php 
$page_title = 'Forgot Password - BSH Sports';
include 'includes/header.php'; 
?>

<style>
    body {
        background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('images/login_bg.avif');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        opacity: 0.15;
        z-index: 0;
    }

    .forgot-wrapper {
        position: relative;
        z-index: 1;
        min-height: calc(100vh - 180px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 16px 32px;
    }

    .forgot-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 36px 32px;
        border-radius: 18px;
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        width: 100%;
        max-width: 420px;
        animation: slideUp 0.6s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .icon-section {
        text-align: center;
        margin-bottom: 24px;
    }

    .icon-circle {
        width: 85px;
        height: 85px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        box-shadow: 0 8px 24px rgba(107, 169, 50, 0.3);
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .icon-circle i {
        font-size: 38px;
        color: white;
    }

    .forgot-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 8px;
        text-align: center;
        letter-spacing: -0.5px;
    }

    .forgot-subtitle {
        font-size: 0.9rem;
        color: #666;
        text-align: center;
        line-height: 1.6;
        margin-bottom: 28px;
    }

    .info-box {
        background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
        border-left: 4px solid #6ba932;
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 24px;
        animation: fadeIn 0.8s ease;
    }

    .info-box p {
        margin: 0;
        font-size: 0.85rem;
        color: #555;
        line-height: 1.6;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .info-box i {
        color: #6ba932;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #333;
        font-weight: 600;
        font-size: 13px;
    }

    .form-label i {
        color: #6ba932;
        margin-right: 6px;
    }

    .input-wrapper {
        position: relative;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px 12px 42px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        color: #1a1a1a;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 16px;
        transition: color 0.3s ease;
    }

    .form-control:focus ~ .input-icon {
        color: #6ba932;
    }

    .form-control::placeholder {
        color: #999;
    }

    .form-control:hover {
        border-color: #6ba932;
        background: #fff;
    }

    .form-control:focus {
        outline: none;
        border-color: #6ba932;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(107, 169, 50, 0.1);
    }

    .btn-submit {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        box-shadow: 0 3px 12px rgba(107, 169, 50, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(107, 169, 50, 0.4);
        background: linear-gradient(135deg, #5a9028 0%, #4a7820 100%);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .btn-submit i {
        font-size: 16px;
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 24px 0;
        color: #999;
        font-size: 12px;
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

    .back-to-login {
        text-align: center;
        padding: 16px;
        background: #f8f9fa;
        border-radius: 10px;
        animation: fadeIn 1s ease;
    }

    .back-to-login p {
        margin: 0;
        color: #666;
        font-size: 13px;
    }

    .back-to-login a {
        color: #6ba932;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .back-to-login a:hover {
        color: #5a9028;
        text-decoration: underline;
    }

    .back-to-login a i {
        font-size: 13px;
    }

    /* Success Message */
    .success-message {
        display: none;
        background: linear-gradient(135deg, #d4edda 0%, #e8f5e9 100%);
        border: 2px solid #6ba932;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
        animation: fadeIn 0.5s ease;
    }

    .success-message.active {
        display: block;
    }

    .success-message-content {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .success-icon {
        width: 40px;
        height: 40px;
        background: #6ba932;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .success-icon i {
        color: white;
        font-size: 18px;
    }

    .success-text {
        flex: 1;
    }

    .success-text h4 {
        margin: 0 0 6px 0;
        font-size: 0.95rem;
        color: #2e7d32;
        font-weight: 700;
    }

    .success-text p {
        margin: 0;
        font-size: 0.85rem;
        color: #555;
        line-height: 1.5;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 576px) {
        .forgot-wrapper {
            padding: 32px 12px 24px;
        }

        .forgot-container {
            padding: 28px 20px;
            border-radius: 14px;
            max-width: 100%;
        }

        .icon-circle {
            width: 72px;
            height: 72px;
            margin-bottom: 14px;
        }

        .icon-circle i {
            font-size: 32px;
        }

        .forgot-title {
            font-size: 1.4rem;
        }

        .forgot-subtitle {
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .info-box {
            padding: 12px 14px;
        }

        .info-box p {
            font-size: 0.8rem;
        }

        .form-control {
            padding: 11px 13px 11px 38px;
            font-size: 13px;
        }

        .input-icon {
            left: 12px;
            font-size: 14px;
        }

        .btn-submit {
            padding: 12px;
            font-size: 14px;
        }

        .form-label {
            font-size: 12px;
        }

        .back-to-login {
            padding: 14px;
        }

        .back-to-login p {
            font-size: 12px;
        }
    }

    @media (max-width: 400px) {
        .forgot-container {
            padding: 24px 16px;
        }

        .forgot-title {
            font-size: 1.25rem;
        }
    }
</style>

<div class="forgot-wrapper">
    <div class="forgot-container">
        <!-- Icon Section -->
        <div class="icon-section">
            <div class="icon-circle">
                <i class="fas fa-lock"></i>
            </div>
            <h1 class="forgot-title">Forgot Password?</h1>
            <p class="forgot-subtitle">
                No worries! Enter your email address and we'll send you instructions to reset your password.
            </p>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <p>
                <i class="fas fa-info-circle"></i>
                <span>You will receive a password reset link via email within a few minutes.</span>
            </p>
        </div>

        <!-- Success Message (Hidden by default) -->
        <div class="success-message" id="successMessage">
            <div class="success-message-content">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="success-text">
                    <h4>Email Sent Successfully!</h4>
                    <p>Please check your inbox and follow the instructions to reset your password.</p>
                </div>
            </div>
        </div>

        <!-- Forgot Password Form -->
        <form action="process/forgot_password_process.php" method="post" id="forgotPasswordForm">
            <div class="form-group">
                <label class="form-label" for="email">
                    <i class="fas fa-envelope"></i>
                    Email Address
                </label>
                <div class="input-wrapper">
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        class="form-control" 
                        placeholder="Enter your registered email"
                        required
                        autocomplete="email"
                    >
                    <i class="fas fa-envelope input-icon"></i>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i>
                Send Reset Link
            </button>

            <div class="divider">
                <span>OR</span>
            </div>

            <div class="back-to-login">
                <p>
                    <a href="/balayan_sh/login.php">
                        <i class="fas fa-arrow-left"></i>
                        Back to Login
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

<script>
    // Form submission handler
    document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
        // Uncomment this if you want to show success message without page reload
        // e.preventDefault();
        
        const email = document.getElementById('email').value.trim();
        
        if (!email) {
            alert('Please enter your email address.');
            return false;
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            return false;
        }

        // Optional: Add loading state to button
        const submitBtn = this.querySelector('.btn-submit');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        // If you want to show success message without redirect, uncomment below:
        /*
        setTimeout(() => {
            document.getElementById('successMessage').classList.add('active');
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Reset Link';
            submitBtn.disabled = false;
            this.reset();
        }, 1500);
        */
    });

    // Email input auto-focus
    window.addEventListener('load', function() {
        document.getElementById('email').focus();
    });
</script>

<?php include 'includes/footer.php'; ?>