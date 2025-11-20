<?php
session_start();
require_once '../config/database.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../forgot_password.php');
    exit();
}

// Get and sanitize email input
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Please enter a valid email address.';
    header('Location: ../forgot_password.php');
    exit();
}

try {
    // Check if email exists in database
    $stmt = $conn->prepare("SELECT id, first_name, email FROM users WHERE email = ? AND status = 'active'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // For security, don't reveal if email exists or not
        $_SESSION['success'] = 'If your email is registered, you will receive a password reset link shortly.';
        header('Location: ../forgot_password.php');
        exit();
    }
    
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $first_name = $user['first_name'];
    
    // Generate unique reset token
    $token = bin2hex(random_bytes(32));
    $token_hash = hash('sha256', $token);
    
    // Set expiry time (1 hour from now)
    $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Store token in database
    $stmt = $conn->prepare("
        UPDATE users 
        SET reset_token = ?, 
            reset_token_expiry = ? 
        WHERE id = ?
    ");
    $stmt->bind_param("ssi", $token_hash, $expiry, $user_id);
    $stmt->execute();
    
    // Create reset link
    $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/balayan_sh/reset_password.php?token=" . $token;
    
    // Email configuration
    $to = $email;
    $subject = "Password Reset Request - Balayan Smashers Hub";
    
    // Email message (HTML format)
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                background-color: #f4f4f4;
                margin: 0;
                padding: 0;
            }
            .email-container {
                max-width: 600px;
                margin: 20px auto;
                background: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }
            .email-header {
                background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
                color: white;
                padding: 30px;
                text-align: center;
            }
            .email-header h1 {
                margin: 0;
                font-size: 24px;
            }
            .email-body {
                padding: 30px;
            }
            .email-body h2 {
                color: #2c3e50;
                font-size: 20px;
                margin-top: 0;
            }
            .email-body p {
                color: #555;
                font-size: 15px;
                line-height: 1.8;
            }
            .reset-button {
                display: inline-block;
                background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
                color: white;
                padding: 14px 30px;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
                margin: 20px 0;
                font-size: 16px;
            }
            .info-box {
                background: #f8f9fa;
                border-left: 4px solid #6ba932;
                padding: 15px;
                margin: 20px 0;
                border-radius: 5px;
            }
            .info-box p {
                margin: 0;
                font-size: 14px;
                color: #666;
            }
            .email-footer {
                background: #f8f9fa;
                padding: 20px;
                text-align: center;
                font-size: 13px;
                color: #777;
            }
            .email-footer a {
                color: #6ba932;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <div class='email-container'>
            <div class='email-header'>
                <h1>🔒 Password Reset Request</h1>
            </div>
            <div class='email-body'>
                <h2>Hi " . htmlspecialchars($first_name) . ",</h2>
                <p>We received a request to reset your password for your Balayan Smashers Hub account.</p>
                <p>Click the button below to reset your password:</p>
                
                <center>
                    <a href='" . $reset_link . "' class='reset-button'>Reset Password</a>
                </center>
                
                <div class='info-box'>
                    <p><strong>⏰ This link will expire in 1 hour.</strong></p>
                    <p>If you didn't request a password reset, please ignore this email or contact us if you have concerns.</p>
                </div>
                
                <p>Alternatively, you can copy and paste this link into your browser:</p>
                <p style='word-break: break-all; color: #6ba932; font-size: 13px;'>" . $reset_link . "</p>
                
                <p style='margin-top: 30px;'>Best regards,<br><strong>Balayan Smashers Hub Team</strong></p>
            </div>
            <div class='email-footer'>
                <p>
                    Balayan Smashers Hub<br>
                    Brgy. Calzada, Ermita, Balayan, Batangas<br>
                    📞 0966 793 3067 | 📧 info@balayansmashers.com
                </p>
                <p style='margin-top: 15px; font-size: 12px;'>
                    This is an automated email. Please do not reply to this message.
                </p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Balayan Smashers Hub <noreply@balayansmashers.com>" . "\r\n";
    $headers .= "Reply-To: info@balayansmashers.com" . "\r\n";
    
    // Send email
    if (mail($to, $subject, $message, $headers)) {
        $_SESSION['success'] = 'Password reset link has been sent to your email address. Please check your inbox.';
    } else {
        // If email fails, still show generic message for security
        $_SESSION['success'] = 'If your email is registered, you will receive a password reset link shortly.';
        
        // Log error for admin (optional)
        error_log("Failed to send password reset email to: " . $email);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    // Log error but don't reveal details to user
    error_log("Password reset error: " . $e->getMessage());
    $_SESSION['error'] = 'An error occurred. Please try again later.';
}

$conn->close();
header('Location: ../forgot_password.php');
exit();
?>