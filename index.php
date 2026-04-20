<?php
require_once 'includes/header.php';
?>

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

    <!-- Welcome Section -->
    <section class="section">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <h2>Welcome to Villa Soledad Resort</h2>
                <p>Your perfect destination for relaxation and unforgettable memories. Whether you're planning a family vacation, a romantic getaway, or a group celebration, our resort offers the ideal setting for your special moments.</p>
                <p>Enjoy our world-class amenities, comfortable accommodations, and exceptional service that will make your stay truly memorable.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" style="background: var(--bg-light);">
        <div class="container">
            <div style="text-align: center;">
                <h2>Get in Touch</h2>
                <p>Ready to book your stay? Contact us today!</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
                    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-phone" style="font-size: 2rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                        <h3>Phone</h3>
                        <p><?php echo SITE_PHONE; ?></p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-envelope" style="font-size: 2rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                        <h3>Email</h3>
                        <p><?php echo SITE_EMAIL; ?></p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                        <h3>Location</h3>
                        <p>Paradise Beach Road</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="location">
        <div class="container">
            <div class="location-header">
                <h2>IT'S LOCATED AT</h2>
                <p class="location-text"><i class="fas fa-map-marker-alt"></i> Brgy. Soledad, San Pablo City, Laguna</p>
            </div>
            <div class="map-container">
                <div>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3870.660196565071!2d121.31243131083069!3d14.03814539054243!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd4301035b4ef3%3A0xd22111becbb8a4!2sVilla%20Soledad%20Garden%20Resort!5e0!3m2!1sen!2sph!4v1774250669779!5m2!1sen!2sph" width="100%" height="100%" style="border:none; min-height: 420px; border-radius: 10px;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="map-info">
                    <div class="map-info-item">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <h4>Contact</h4>
                            <p>+63 (917) 123-4567</p>
                        </div>
                    </div>
                    <div class="map-info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>bookings@villasoledad.com</p>
                        </div>
                    </div>
                    <div class="map-info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Hours</h4>
                            <p>Open 24/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facade Section -->
    <section class="section facade-section">
        <div class="container">
            <h2>FACADE</h2>
            <div class="facade-grid">
                <div class="facade-card">
                    <div class="facade-card-image">
                        <img src="" alt="Resort facade 1" class="facade-image" loading="lazy">
                    </div>
                </div>
                <div class="facade-card">
                    <div class="facade-card-image">
                        <img src="" alt="Resort facade 2" class="facade-image" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="section reviews">
        <div class="container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2>Reviews</h2>
                <p>Share your experience or read what other guests loved about Villa Soledad.</p>
            </div>
            <div class="review-form">
                <?php if ($currentUser && $currentUser->isLoggedIn()): ?>
                    <form action="<?php echo SITE_URL; ?>controllers/ReviewController.php?action=create" method="POST">
                        <div class="star-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star" data-rating="<?php echo $i; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <textarea name="review_text" id="reviewText" placeholder="Tell us about your stay at Villa Soledad" required></textarea>
                        <input type="hidden" name="rating" id="ratingInput" value="0">
                        <button type="submit" class="btn-primary">Submit Review</button>
                    </form>
                <?php else: ?>
                    <div class="review-form-box" style="text-align: center; padding: 2rem;">
                        <p><strong><a href="#" onclick="event.preventDefault(); openLoginModal()">Login</a></strong> to share your experience with the resort.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="reviews-list" id="reviewsList">
                <?php if (!empty($recentReviews)): ?>
                    <?php foreach ($recentReviews as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <span class="review-author"><?php echo htmlspecialchars($review['fullname'] ?? 'Guest'); ?></span>
                                <span class="review-rating"><?php echo $review['stars_html'] ?? ''; ?></span>
                            </div>
                            <p><?php echo htmlspecialchars($review['review_text']); ?></p>
                            <div class="review-date"><?php echo htmlspecialchars($review['created_ago'] ?? ''); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="review-item">
                        <p>No reviews have been submitted yet. Be the first to share your stay!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php
require_once 'includes/footer.php';
?>
