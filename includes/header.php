<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../controllers/ReviewController.php';

$user = new User();
$reviewController = new ReviewController();
$currentUser = $user->getCurrentUser();
$recentReviews = $reviewController->getRecentReviews(3);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        #loginPopup.login-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        #loginPopup.login-modal.show {
            display: flex;
        }

        .login-modal-content {
            width: min(520px, 100%);
            max-width: 520px;
            background: #ffffff;
            border-radius: 30px;
            padding: 2.5rem;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.18);
            border: 1px solid rgba(148, 163, 184, 0.16);
            position: relative;
            transform: translateY(-10px);
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        .login-modal.show .login-modal-content {
            transform: translateY(0);
            opacity: 1;
        }

        .login-modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: transparent;
            border: none;
            color: #475569;
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .login-modal-close:hover {
            color: #0f172a;
        }

        .login-popup-header h2 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            color: #1f3a8a;
        }

        .login-popup-header p {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 1.8rem;
        }

        .login-popup-buttons {
            display: grid;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .social-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .social-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
        }

        .social-btn-google {
            background: #2563eb;
            color: #ffffff;
            border: 1px solid transparent;
        }

        .social-btn-facebook {
            background: #111827;
            color: #ffffff;
            border: 1px solid transparent;
        }

        .login-popup-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1rem 0 1.2rem;
            color: #94a3b8;
            font-size: 0.9rem;
            letter-spacing: 0.1em;
        }

        .login-popup-divider::before,
        .login-popup-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
            margin: 0 1rem;
        }

        .login-popup-disclaimer {
            color: #64748b;
            font-size: 0.88rem;
            line-height: 1.6;
        }

        .login-popup-disclaimer a {
            color: #2563eb;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="nav">
                <div class="logo" style="display: flex; align-items: center; gap: 1rem;">
                    <img src="<?php echo SITE_URL; ?>images/logo.jpg" alt="Villa Soledad Garden Resort Logo" style="height: 60px; width: 60px; object-fit: cover; border-radius: 50%; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <span style="font-size: 1.5rem; font-weight: 700; color: white;">Villa Soledad Garden Resort</span>
                </div>
                <button class="mobile-menu-toggle" onclick="toggleMobileMenu()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; display: none;">
                    <i class="fas fa-bars"></i>
                </button>
                <nav class="nav-links" id="navLinks">
                    <a href="<?php echo SITE_URL; ?>index.php">Home</a>
                    <a href="<?php echo SITE_URL; ?>views/cottages.php">Cottages</a>
                    <a href="<?php echo SITE_URL; ?>views/pools.php">Pools</a>
                    <a href="<?php echo SITE_URL; ?>views/rooms.php">Rooms</a>
                    <?php if ($user->isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>booking.php">Book Now</a>
                        <a href="<?php echo SITE_URL; ?>my-bookings.php">My Bookings</a>
                        <a href="<?php echo SITE_URL; ?>profile.php">Profile</a>
                        <a href="<?php echo SITE_URL; ?>controllers/AuthController.php?action=logout">Logout</a>
                    <?php else: ?>
                        <button type="button" onclick="openLoginModal()" class="btn-login" style="background: #FF7A3D; color: white; border: none; padding: 0.9rem 2rem; border-radius: 50px; font-weight: 700; font-size: 1rem; cursor: pointer; display: flex; align-items: center; gap: 0.6rem; transition: all 0.3s ease;" onmouseover="this.style.background='#FF6B1F';" onmouseout="this.style.background='#FF7A3D';"><i class="fas fa-user-circle"></i> Login</button>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Login Popup -->
    <div id="loginPopup" class="login-modal" aria-hidden="true" hidden>
        <div class="login-modal-content">
            <button type="button" class="login-modal-close" onclick="closeLoginModal()" aria-label="Close">&times;</button>
            <div class="login-popup-header">
                <h2>Log in</h2>
                <p>Choose a sign-in option to continue to the resort booking system.</p>
            </div>
            <div class="login-popup-buttons">
                <button type="button" class="social-btn social-btn-google" onclick="window.location.href='<?php echo SITE_URL; ?>process_social_login.php?provider=google'">
                    <i class="fab fa-google"></i>
                    Sign in with Google
                </button>
                <button type="button" class="social-btn social-btn-facebook" onclick="window.location.href='<?php echo SITE_URL; ?>process_social_login.php?provider=facebook'">
                    <i class="fab fa-facebook-f"></i>
                    Sign in with Facebook
                </button>
            </div>
            <div class="login-popup-divider"><span>OR</span></div>
            <p class="login-popup-disclaimer">By using our service, you agree with our Terms of service, CCPA Notice and Privacy Notice that details what personal data we collect and use to provide you with the best learning experience.</p>
        </div>
    </div>

    <script>
        function openLoginModal() {
            const modal = document.getElementById('loginPopup');
            if (modal) {
                modal.hidden = false;
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
            }
        }

        function closeLoginModal() {
            const modal = document.getElementById('loginPopup');
            if (modal) {
                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');
                modal.hidden = true;
            }
        }

        document.addEventListener('click', function(event) {
            const modal = document.getElementById('loginPopup');
            if (modal && modal.classList.contains('show') && event.target === modal) {
                closeLoginModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLoginModal();
            }
        });
    </script>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <main>
        <?php if (isset($showHero) && $showHero): ?>
            <!-- Hero Section -->
            <section id="home" class="hero">
                <div class="hero-content">
                    <h1>Pool Resort</h1>
                    <p>great for families, barkada hangouts and reunions.</p>
                    <button class="btn-primary" onclick="scrollToBooking()">Start Booking</button>
                </div>
            </section>
        <?php endif; ?>
