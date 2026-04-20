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
        .auth-container {
            display: flex;
            min-height: 100vh;
            background: #f9fafb;
        }
        
        .auth-left {
            flex: 1;
            background: linear-gradient(rgba(30, 58, 138, 0.6), rgba(30, 58, 138, 0.6)), 
                        url('images/hero-bg.jpg') no-repeat center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: white;
        }
        
        .auth-left-content {
            text-align: center;
            max-width: 400px;
        }
        
        .auth-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 2rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .auth-left-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .auth-left-content p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 0.5rem;
        }
        
        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .auth-form-container {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 2px solid #e5e7eb;
        }
        
        .auth-form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            gap: 1rem;
        }
        
        .auth-form-header h2 {
            color: var(--primary-blue);
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
        }
        
        .auth-icon {
            color: var(--primary-blue);
            font-size: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 2px solid var(--border-gray);
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--accent-orange);
        }
        
        .forgot-password {
            text-align: right;
            margin-bottom: 1.5rem;
        }
        
        .forgot-password a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: var(--accent-orange);
        }
        
        .btn-auth {
            width: 100%;
            padding: 1rem;
            background: var(--accent-orange);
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
            background: var(--light-orange);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(249, 115, 22, 0.3);
        }
        
        .auth-link {
            text-align: center;
            margin-bottom: 1.5rem;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .auth-link a {
            color: var(--accent-orange);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .auth-link a:hover {
            color: var(--primary-blue);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-gray);
        }
        
        .btn-google {
            width: 100%;
            padding: 0.8rem;
            background: var(--white);
            color: var(--primary-blue);
            border: 2px solid var(--border-gray);
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .btn-google:hover {
            border-color: var(--accent-orange);
            background: rgba(249, 115, 22, 0.05);
            color: var(--accent-orange);
        }
        
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-left {
                min-height: 300px;
            }
            
            .auth-left-content h1 {
                font-size: 2rem;
            }
            
            .auth-form-container {
                margin: 2rem 1rem;
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Left Side -->
        <div class="auth-left">
            <div class="auth-left-content">
                <div class="auth-logo">
                    <i class="fas fa-hotel"></i>
                </div>
                <h1>Hi! Welcome to Resort</h1>
                <p>Booking and Reservation Site</p>
                <p><?php echo RESORT_ADDRESS; ?></p>
            </div>
        </div>
        
        <!-- Right Side -->
        <div class="auth-right">
            <div class="auth-form-container">
                <div class="auth-form-header">
                    <h2>Login</h2>
                    <i class="fas fa-user-circle auth-icon"></i>
                </div>
                
                <form method="POST" action="process_login.php">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email/Number" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    
                    <div class="forgot-password">
                        <a href="#">Forgot password?</a>
                    </div>
                    
                    <button type="submit" class="btn-auth">Login</button>
                </form>
                
                <div class="auth-link">
                    Don't have an account? <a href="signup.php">Sign Up</a>
                </div>
                
                <div class="divider">OR continue with</div>
                
                <button class="btn-google" onclick="window.location.href='process_social_login.php?provider=google'">
                    <i class="fab fa-google"></i> Google
                </button>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
