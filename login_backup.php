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

        <form class="auth-form" method="POST" id="loginForm" onsubmit="handleLogin(event)">
            <div class="input-group">
                <input type="text" name="email_number" placeholder="Email/Number" required>
            </div>

            <div class="input-group password-group">
                <input type="password" name="password" placeholder="Password" required id="loginPassword">
                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('loginPassword', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <span class="forgot">Forgot password?</span>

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
        </div>
    </div>

</div>

<!-- Email Verification Code Modal -->
<div id="emailVerificationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Email Verification</h3>
            <button class="close-btn" onclick="closeEmailVerification()">&times;</button>
        </div>
        <div class="modal-body">
            <p style="text-align: center; color: #666; margin-bottom: 20px;">
                We've sent a 6-digit verification code to <strong id="emailDisplay"></strong>
            </p>
            <div class="verification-code-input">
                <input 
                    type="text" 
                    id="verificationCodeInput" 
                    maxlength="6" 
                    placeholder="000000"
                    style="font-size: 24px; letter-spacing: 5px; text-align: center; padding: 15px; width: 100%;"
                    onkeypress="handleCodeInput(event)"
                >
            </div>
            <p style="text-align: center; font-size: 12px; color: #777; margin-top: 10px;">
                Enter the code sent to your email
            </p>
            <div class="verification-actions" style="margin-top: 20px;">
                <button class="btn-secondary" onclick="closeEmailVerification()">Cancel</button>
                <button class="btn-primary" onclick="submitVerificationCode()">Verify</button>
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
    // Handle login form submission
    function handleLogin(event) {
        event.preventDefault();
        
        const email_number = document.querySelector('input[name="email_number"]').value;
        const password = document.querySelector('input[name="password"]').value;
        
        if (!email_number || !password) {
            alert('Please fill in all fields');
            return;
        }
        
        showLoading();
        
        // Send verification code request
        fetch('api/send_verification_code.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email_number: email_number,
                password: password
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            
            if (data.success) {
                // Show email verification modal
                document.getElementById('emailDisplay').textContent = data.email;
                document.getElementById('verificationCodeInput').value = '';
                document.getElementById('emailVerificationModal').classList.add('show');
            } else {
                alert(data.message || 'Login failed');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            alert('An error occurred during login');
        });
    }
    
    // Handle verification code input
    function handleCodeInput(event) {
        if (event.key === 'Enter') {
            submitVerificationCode();
        }
    }
    
    // Submit verification code
    function submitVerificationCode() {
        const code = document.getElementById('verificationCodeInput').value.trim();
        
        if (code.length !== 6) {
            alert('Please enter a 6-digit code');
            return;
        }
        
        if (!/^\d+$/.test(code)) {
            alert('Code must contain only numbers');
            return;
        }
        
        showLoading();
        
        fetch('api/verify_code.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                code: code
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            
            if (data.success) {
                // Redirect to dashboard
                window.location.href = data.redirect || 'index.php';
            } else {
                alert(data.message || 'Verification failed');
                document.getElementById('verificationCodeInput').value = '';
                document.getElementById('verificationCodeInput').focus();
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            alert('An error occurred during verification');
        });
    }
    
    // Close email verification modal
    function closeEmailVerification() {
        document.getElementById('emailVerificationModal').classList.remove('show');
    }
    
    // Close verification modal
    function closeVerificationModal() {
        document.getElementById('verificationModal').classList.remove('show');
    }
    
    // Toggle password visibility
    function togglePasswordVisibility(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    // Show loading overlay
    function showLoading() {
        document.getElementById('loadingOverlay').classList.add('show');
    }
    
    // Hide loading overlay
    function hideLoading() {
        document.getElementById('loadingOverlay').classList.remove('show');
    }
    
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
</script>

</body>
</html>
