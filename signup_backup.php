<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Sign Up</title>
    
    <!-- LINK CSS -->
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

            <h1>Join Us at</h1>
            <h2>Resort</h2>

            <p>Create your account and start booking</p>
            <p>your perfect getaway today</p>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
        <h2>Sign Up</h2>

        <form class="auth-form" method="POST" action="process_signup.php" id="signupForm" onsubmit="showLoading(); return true;">
            <div class="input-group">
                <input type="text" name="fullname" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="input-group">
                <input type="tel" name="phone" placeholder="Phone Number" required>
            </div>

            <div class="input-group password-group">
                <input type="password" name="password" placeholder="Password" required id="signupPassword">
                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('signupPassword', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <div class="input-group password-group">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required id="confirmPassword">
                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('confirmPassword', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <button type="submit">Sign Up</button>
        </form>

        <div class="register">
            Already have an account? <a href="login.php">Login!</a>
        </div>
    </div>

</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-spinner">
        <i class="fas fa-spinner fa-spin"></i>
        <p>Creating Account...</p>
    </div>
</div>

<script src="js/script.js"></script>
<script>
    // Form submission with loading
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        // Validate passwords match
        const password = document.getElementById('signupPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
        
        // Show loading
        showLoading();
        
        // Form will submit normally
        return true;
    });

    // Password confirmation validation
    function validatePasswordMatch() {
        const password = document.getElementById('signupPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        
        if (password && confirmPassword) {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }
    }

    // Add real-time validation
    document.addEventListener('DOMContentLoaded', function() {
        const signupPassword = document.getElementById('signupPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        
        if (signupPassword && confirmPassword) {
            confirmPassword.addEventListener('input', validatePasswordMatch);
            signupPassword.addEventListener('input', validatePasswordMatch);
        }
    });

    console.log('Signup page loaded successfully');
</script>

</body>
</html>
