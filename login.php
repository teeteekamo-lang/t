<?php
session_start();
require_once 'config/database.php';
require_once 'config/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Villa Soledad Resort</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        
        .auth-wrapper {
            width: 100%;
            max-width: 1100px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            border: 2px solid #e5e7eb;
        }
        
        .auth-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 600px;
        }
        
        .auth-left {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.5) 0%, rgba(30, 58, 138, 0.5) 100%), 
                        url('images/hero-bg.jpg') no-repeat center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            color: white;
            border-radius: 25px 0 0 25px;
        }
        
        .auth-left-content {
            text-align: center;
            max-width: 350px;
        }
        
        .auth-logo {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 2rem;
            border: 3px solid rgba(255, 255, 255, 0.4);
        }
        
        .auth-left-content h1 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
        }
        
        .auth-left-content p {
            font-size: 1rem;
            opacity: 0.95;
            margin-bottom: 0.8rem;
            line-height: 1.4;
        }
        
        .auth-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: white;
        }
        
        .auth-form-container {
            width: 100%;
            max-width: 350px;
        }
        
        .auth-form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            gap: 1rem;
        }
        
        .auth-form-header h2 {
            color: #1e3a8a;
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.95rem 1.2rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #f97316;
            background: white;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }
        
        .form-group input::placeholder {
            color: #9ca3af;
        }
        
        .forgot-password {
            text-align: right;
            margin-bottom: 1.5rem;
        }
        
        .forgot-password a {
            color: #6b7280;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: #f97316;
        }
        
        .btn-auth {
            width: 100%;
            padding: 1rem;
            background: #f97316;
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .btn-auth:hover {
            background: #fb923c;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(249, 115, 22, 0.3);
        }
        
        .btn-auth:active {
            transform: translateY(0);
        }
        
        .auth-link {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .auth-link a {
            color: #f97316;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .auth-link a:hover {
            color: #1e3a8a;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            color: #6b7280;
            font-size: 0.85rem;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }
        
        .btn-google {
            width: 100%;
            padding: 0.9rem;
            background: white;
            color: #1e3a8a;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .btn-google:hover {
            border-color: #f97316;
            background: rgba(249, 115, 22, 0.05);
            color: #f97316;
        }
        
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .password-wrapper input {
            width: 100%;
            padding-right: 2.8rem;
        }
        
        .password-toggle {
            position: absolute;
            right: 1.2rem;
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: #f97316;
        }
        
        @media (max-width: 768px) {
            .auth-container {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            
            .auth-left {
                min-height: 300px;
                border-radius: 25px 25px 0 0;
                padding: 2rem 1.5rem;
            }
            
            .auth-left-content h1 {
                font-size: 1.8rem;
            }
            
            .auth-right {
                border-radius: 0 0 25px 25px;
                padding: 2rem 1.5rem;
            }
            
            .auth-form-container {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-container">
            <!-- Left Side -->
            <div class="auth-left">
                <div class="auth-left-content">
                    <div class="auth-logo">🏨</div>
                    <h1>Hi! Welcome</h1>
                    <p>to Villa Soledad</p>
                    <p>Garden Resort</p>
                </div>
            </div>
            
            <!-- Right Side -->
            <div class="auth-right">
                <div class="auth-form-container">
                <?php if (isset($_SESSION['success'])): ?>
                    <div style="background: #d1fae5; border: 2px solid #10b981; color: #047857; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: center;">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div style="background: #fee2e2; border: 2px solid #ef4444; color: #991b1b; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: center;">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                <div class="auth-form-header">
                    <h2>Log in</h2>
                </div>
                
                <p style="color: #6b7280; font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.4;">We'll sign you in, or create an account if you don't have one.</p>
                
                <button type="button" class="btn-google" onclick="window.location.href='process_social_login.php?provider=google'" style="background: #1E56DB; color: white; border: none; margin-bottom: 1rem;">
                    <i class="fab fa-google"></i> Sign in with Google
                </button>
                
                <button type="button" class="btn-google" onclick="window.location.href='process_social_login.php?provider=facebook'" style="background: #1F2937; color: white; border: none; margin-bottom: 2rem;">
                    <i class="fab fa-facebook"></i> Sign in with Facebook
                </button>
                
                <div class="divider">OR</div>
                
                <form method="POST" action="process_login.php" style="margin-top: 1.5rem;">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email address" required style="width: 100%; padding: 0.95rem 1.2rem; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 0.95rem; transition: all 0.3s ease;">
                    </div>
                    
                    <div class="form-group">
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" placeholder="Password" required style="width: 100%; padding: 0.95rem 1.2rem; padding-right: 2.8rem; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 0.95rem; transition: all 0.3s ease;">
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)" style="position: absolute; right: 1.2rem; background: none; border: none; color: #9ca3af; cursor: pointer; font-size: 1.1rem; padding: 0;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="forgot-password" style="text-align: right; margin-bottom: 1.5rem;">
                        <a href="#" style="color: #6b7280; text-decoration: none; font-size: 0.85rem;">Forgot password?</a>
                    </div>
                    
                    <button type="submit" class="btn-auth" style="width: 100%; padding: 1rem; background: #f97316; color: white; border: none; border-radius: 25px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; margin-bottom: 1.5rem;">
                        Login
                    </button>
                </form>
                
                <p style="color: #9ca3af; font-size: 0.75rem; text-align: center; margin-top: 1.5rem; line-height: 1.4;">
                    By using our service, you agree with our <a href="#" style="color: #6b7280; text-decoration: underline;">Terms of service</a>, <a href="#" style="color: #6b7280; text-decoration: underline;">CCPA Notice</a> and <a href="#" style="color: #6b7280; text-decoration: underline;">Privacy Notice</a> that details what personal data we collect and use to provide you with the best learning experience.
                </p>
            </div>
        </div>
    </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        function togglePasswordVisibility(fieldId, button) {
            event.preventDefault();
            const passwordField = document.getElementById(fieldId);
            const icon = button.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
