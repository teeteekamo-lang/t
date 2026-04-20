<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Login</title>
    
    <!-- LINK CSS -->
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Sign-In -->
    <meta name="google-signin-client_id" content="YOUR_GOOGLE_CLIENT_ID">
    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <!-- Facebook SDK -->
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
</head>
<body>

<div class="container">

    <!-- LEFT SIDE -->
    <div class="left">
        <div class="overlay"></div>

        <div class="left-content">
            <div class="logo">
                <i class="fas fa-umbrella-beach"></i>
            </div>

            <h1>Hi! Welcome to</h1>
            <h2>Resort</h2>

            <p>Booking and Reservation Site</p>
            <p>San Pablo City, Laguna</p>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
        <h2>Login</h2>

        <form class="auth-form" method="POST" action="process_login.php" id="loginForm">
            <div class="input-group">
                <input type="text" name="email_number" placeholder="Email/Number" required>
            </div>

            <div class="input-group password-group">
                <input type="password" name="password" placeholder="Password" required id="loginPassword">
                <span class="forgot">Forgot password?</span>
                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('loginPassword', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="register">
            Don't have an account? <a href="signup.php">Register!</a>
        </div>
        
        <!-- Social Login Options -->
        <div class="social-login-section">
            <div class="divider">
                <span>OR continue with</span>
            </div>
            <div class="social-buttons">
                <button type="button" class="btn-social btn-google" onclick="handleGoogleSignIn()">
                    <i class="fab fa-google"></i>
                    Google
                </button>
                <button type="button" class="btn-social btn-facebook" onclick="handleFacebookSignIn()">
                    <i class="fab fa-facebook-f"></i>
                    Facebook
                </button>
            </div>
            
            <!-- Test button for development -->
            <div style="margin-top: 10px; text-align: center;">
                <button type="button" class="btn-secondary" onclick="testVerificationModal()" style="font-size: 0.8rem; padding: 8px 12px;">
                    <i class="fas fa-bug"></i> Test Modal
                </button>
            </div>
        </div>
    </div>

</div>

<!-- Verification Modal -->
<div id="verificationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Verify Your Identity</h3>
            <button class="close-btn" onclick="closeVerificationModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="verification-info">
                <div class="user-avatar" id="userAvatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <h4 id="userName">User Name</h4>
                    <p id="userEmail">user@example.com</p>
                    <p class="verification-message">Please verify this is your account</p>
                </div>
            </div>
            <div class="verification-actions">
                <button class="btn-secondary" onclick="cancelVerification()">Cancel</button>
                <button class="btn-primary" onclick="confirmVerification()">Confirm & Login</button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-spinner">
        <i class="fas fa-spinner fa-spin"></i>
        <p>Authenticating...</p>
    </div>
</div>

<script src="js/script.js"></script>
<script>
    // Initialize Facebook SDK
    window.fbAsyncInit = function() {
        try {
            FB.init({
                appId: 'YOUR_FACEBOOK_APP_ID',
                cookie: true,
                xfbml: true,
                version: 'v18.0'
            });
            console.log('Facebook SDK initialized successfully');
        } catch (error) {
            console.error('Facebook SDK initialization failed:', error);
        }
    };
    
    // Initialize Google Sign-In when page loads
    window.addEventListener('load', function() {
        setTimeout(function() {
            if (typeof gapi !== 'undefined') {
                try {
                    gapi.load('auth2', function() {
                        gapi.auth2.init({
                            client_id: 'YOUR_GOOGLE_CLIENT_ID',
                            cookiepolicy: 'single_host_origin',
                            scope: 'profile email'
                        });
                        console.log('Google Sign-In initialized successfully');
                    });
                } catch (error) {
                    console.error('Google Sign-In initialization failed:', error);
                }
            } else {
                console.warn('Google API not loaded');
            }
        }, 1000);
    });
    
    // Add debug info
    console.log('Login page loaded, checking for social APIs...');
</script>

</body>
</html>
