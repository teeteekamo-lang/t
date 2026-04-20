<?php
session_start();
require_once '../config/database.php';
require_once '../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$roomId = $_GET['id'] ?? null;
$type = $_GET['type'] ?? 'room'; // room, cottage

// Get database connection
$db = new Database();
$conn = $db->getConnection();

// Fetch room details
if ($roomId) {
    $roomSql = "SELECT * FROM rooms WHERE id = ?";
    $roomStmt = $conn->prepare($roomSql);
    $roomStmt->bind_param("i", $roomId);
    $roomStmt->execute();
    $roomResult = $roomStmt->get_result();
    $room = $roomResult->fetch_assoc();
} else {
    $room = [];
}

// Handle booking submission
$bookingMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkIn = $_POST['check_in'] ?? '';
    $checkOut = $_POST['check_out'] ?? '';
    $guests = $_POST['guests'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if (!empty($checkIn) && !empty($checkOut) && !empty($guests) && !empty($name)) {
        // Calculate total price
        $checkInDate = new DateTime($checkIn);
        $checkOutDate = new DateTime($checkOut);
        $interval = $checkInDate->diff($checkOutDate);
        $days = $interval->days ?: 1;
        $totalPrice = ($room['price'] ?? 0) * $days;

        // Insert booking
        $bookingSql = "INSERT INTO bookings (user_id, room_id, check_in, check_out, guests, total_price, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $bookingStmt = $conn->prepare($bookingSql);
        $bookingStmt->bind_param("iissiis", $userId, $roomId, $checkIn, $checkOut, $guests, $totalPrice, $notes);

        if ($bookingStmt->execute()) {
            $bookingMessage = '<div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;"><i class="fas fa-check-circle"></i> Booking confirmed! Booking ID: ' . $bookingStmt->insert_id . '</div>';
            $_POST = []; // Clear form
        } else {
            $bookingMessage = '<div style="background-color: #fee2e2; color: #7f1d1d; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;"><i class="fas fa-exclamation-circle"></i> Error creating booking. Please try again.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Stay - Villa Soledad</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .booking-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin: 3rem 0;
        }

        .booking-form {
            background: var(--white);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .booking-summary {
            background: var(--white);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            height: fit-content;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary-blue);
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--border-gray);
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem;
            border-bottom: 1px solid var(--border-gray);
        }

        .summary-item label {
            color: var(--text-light);
        }

        .summary-item strong {
            color: var(--text-dark);
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0.8rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--accent-orange);
            background: var(--bg-light);
            border-radius: 5px;
            margin-top: 1rem;
        }

        .btn-confirm {
            background-color: var(--accent-orange);
            color: var(--white);
            padding: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .btn-confirm:hover {
            background-color: var(--light-orange);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(249, 115, 22, 0.3);
        }

        .room-preview {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--accent-orange);
        }

        .room-preview h3 {
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .room-preview p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .room-price {
            font-size: 1.5rem;
            color: var(--accent-orange);
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .booking-container {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header">
        <div class="container">
            <div class="nav">
                <a href="../index.php" class="logo">
                    <i class="fas fa-hotel"></i>
                    Villa Soledad
                </a>
                <nav class="nav-links">
                    <a href="../index.php">Home</a>
                    <a href="../index.php#rooms">Rooms</a>
                    <a href="../index.php#cottages">Cottages</a>
                    <a href="../index.php#pools">Pools</a>
                    <a href="dashboard.php" class="btn-profile" style="background-color: var(--accent-orange);">
                        <i class="fas fa-user-circle"></i> Dashboard
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Booking Section -->
    <div class="container">
        <h1 style="color: var(--primary-blue); margin-top: 2rem; margin-bottom: 1rem;">
            <i class="fas fa-calendar-alt"></i> Book Your Stay
        </h1>

        <div class="booking-container">
            <!-- Booking Form -->
            <div class="booking-form">
                <?php echo $bookingMessage; ?>

                <h2 style="color: var(--primary-blue); margin-bottom: 1.5rem;">Reservation Details</h2>

                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="check_in">Check-in Date *</label>
                            <input type="date" id="check_in" name="check_in" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="check_out">Check-out Date *</label>
                            <input type="date" id="check_out" name="check_out" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="guests">Number of Guests *</label>
                        <select id="guests" name="guests" required>
                            <option value="">Select number of guests</option>
                            <option value="1">1 Guest</option>
                            <option value="2">2 Guests</option>
                            <option value="3">3 Guests</option>
                            <option value="4">4 Guests</option>
                            <option value="5">5 Guests</option>
                            <option value="6">6 Guests</option>
                            <option value="7">7 Guests</option>
                            <option value="8">8+ Guests</option>
                        </select>
                    </div>

                    <h3 style="color: var(--primary-blue); margin: 2rem 0 1rem 0;">Guest Information</h3>

                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Special Requests / Notes</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Any special requests or additional information..."></textarea>
                    </div>

                    <button type="submit" class="btn-confirm">
                        <i class="fas fa-check"></i> Confirm Booking
                    </button>
                </form>

                <div style="background: var(--bg-light); padding: 1.5rem; border-radius: 10px; margin-top: 2rem;">
                    <h3 style="color: var(--primary-blue); margin-bottom: 1rem;"><i class="fas fa-info-circle"></i> Booking Policies</h3>
                    <ul style="color: var(--text-light); font-size: 0.9rem; line-height: 1.6;">
                        <li>Check-in: 2:00 PM | Check-out: 12:00 PM</li>
                        <li>Cancellation 14 days before: Full refund</li>
                        <li>Cancellation within 14 days: 50% refund</li>
                        <li>Payment upon arrival</li>
                        <li>Valid ID required</li>
                    </ul>
                </div>
            </div>

            <!-- Booking Summary -->
            <aside class="booking-summary">
                <h2 style="color: var(--primary-blue); margin-bottom: 1.5rem;">Booking Summary</h2>

                <?php if (!empty($room)): ?>
                <div class="room-preview">
                    <h3><?php echo htmlspecialchars($room['room_name'] ?? 'Room'); ?></h3>
                    <p><?php echo htmlspecialchars($room['description'] ?? 'Cozy and comfortable accommodation'); ?></p>
                    <div class="room-price">₱<?php echo number_format($room['price'] ?? 0, 2); ?>/night</div>
                </div>
                <?php endif; ?>

                <div class="summary-item">
                    <label>Check-in:</label>
                    <strong id="summaryCheckIn">-</strong>
                </div>

                <div class="summary-item">
                    <label>Check-out:</label>
                    <strong id="summaryCheckOut">-</strong>
                </div>

                <div class="summary-item">
                    <label>Number of Nights:</label>
                    <strong id="summaryNights">0</strong>
                </div>

                <div class="summary-item">
                    <label>Number of Guests:</label>
                    <strong id="summaryGuests">0</strong>
                </div>

                <div class="summary-item">
                    <label>Price per Night:</label>
                    <strong>₱<?php echo number_format($room['price'] ?? 0, 2); ?></strong>
                </div>

                <div class="summary-total">
                    <span>Total Amount:</span>
                    <span id="summaryTotal">₱0.00</span>
                </div>

                <div style="background: var(--bg-light); padding: 1rem; border-radius: 5px; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
                    <i class="fas fa-lock"></i> Secure booking. Your information is protected.
                </div>
            </aside>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 4rem;">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><?php echo RESORT_PHONE ?? '+63 (0) 123 456 789'; ?></p>
                    <p><?php echo RESORT_EMAIL ?? 'info@villasoledad.com'; ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Villa Soledad Resort. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const pricePerNight = <?php echo $room['price'] ?? 0; ?>;

        function updateSummary() {
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;
            const guests = document.getElementById('guests').value;

            document.getElementById('summaryCheckIn').textContent = checkIn ? new Date(checkIn).toLocaleDateString('en-PH') : '-';
            document.getElementById('summaryCheckOut').textContent = checkOut ? new Date(checkOut).toLocaleDateString('en-PH') : '-';
            document.getElementById('summaryGuests').textContent = guests || '0';

            if (checkIn && checkOut) {
                const checkInDate = new Date(checkIn);
                const checkOutDate = new Date(checkOut);
                const nights = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                const total = nights * pricePerNight;

                document.getElementById('summaryNights').textContent = nights > 0 ? nights : 0;
                document.getElementById('summaryTotal').textContent = '₱' + (total > 0 ? total.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : '0.00');
            }
        }

        document.getElementById('check_in').addEventListener('change', updateSummary);
        document.getElementById('check_out').addEventListener('change', updateSummary);
        document.getElementById('guests').addEventListener('change', updateSummary);
    </script>
</body>
</html>