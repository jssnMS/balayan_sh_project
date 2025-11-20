<?php include 'includes/header.php'; ?>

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

    .login-wrapper {
        position: relative;
        z-index: 1;
        min-height: calc(100vh - 180px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 16px 32px;
    }

    .login-container {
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

    .brand-section {
        text-align: center;
        margin-bottom: 28px;
    }

    .brand-logo {
        max-width: 85px;
        height: auto;
        margin-bottom: 12px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }

    .brand-title {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }

    .brand-subtitle {
        font-size: 13px;
        color: #666;
        font-weight: 500;
    }

    .form-group {
        margin-bottom: 16px;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #333;
        font-weight: 600;
        font-size: 13px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        color: #1a1a1a;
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

    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        padding: 7px;
        color: #666;
        transition: all 0.3s ease;
        border-radius: 6px;
    }

    .password-toggle:hover {
        color: #6ba932;
        background: rgba(107, 169, 50, 0.1);
    }

    .password-toggle i {
        font-size: 16px;
    }

    .forgot-password {
        text-align: right;
        margin-bottom: 20px;
    }

    .forgot-password a {
        color: #6ba932;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .forgot-password a:hover {
        color: #5a9028;
        text-decoration: underline;
    }

    .btn-login {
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
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(107, 169, 50, 0.4);
        background: linear-gradient(135deg, #5a9028 0%, #4a7820 100%);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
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

    .signup-section {
        text-align: center;
        padding: 16px;
        background: #f8f9fa;
        border-radius: 10px;
        margin-top: 16px;
    }

    .signup-section p {
        margin: 0;
        color: #666;
        font-size: 13px;
    }

    .signup-section a {
        color: #6ba932;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .signup-section a:hover {
        color: #5a9028;
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .login-wrapper {
            padding: 32px 12px 24px;
        }

        .login-container {
            padding: 28px 20px;
            border-radius: 14px;
            max-width: 100%;
        }

        .brand-logo {
            max-width: 72px;
        }

        .brand-title {
            font-size: 21px;
        }

        .brand-subtitle {
            font-size: 12px;
        }

        .form-control {
            padding: 11px 13px;
            font-size: 13px;
        }

        .btn-login {
            padding: 12px;
            font-size: 14px;
        }

        .form-label {
            font-size: 12px;
        }
    }

    @media (max-width: 400px) {
        .login-container {
            padding: 24px 16px;
        }

        .brand-title {
            font-size: 19px;
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-container">
        <!-- Brand Section -->
        <div class="brand-section">
            <img src="images/bsh_logo-removebg.png" alt="BSH Sports" class="brand-logo">
            <h1 class="brand-title">Welcome Back</h1>
            <p class="brand-subtitle">Sign in to continue to your account</p>
        </div>

        <!-- Login Form -->
        <form action="process/login_process.php" method="post">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required style="padding-right: 45px;">
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="forgot-password">
                <a href="/balayan_sh/forgot_password.php">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">Sign In</button>

            <div class="divider">
                <span>OR</span>
            </div>

            <div class="signup-section">
                <p>Don't have an account? <a href="register.php">Create Account</a></p>
            </div>
        </form>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}
</script>

<?php include 'includes/footer.php'; ?>