<?php
session_start();
require_once '../config/database.php';
require_once '../config/config.php';

// Check if user is logged in and is admin (you may need to add an admin field to users table)
// For now, we'll create a simple admin check
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// TODO: Add proper admin role verification
$userId = $_SESSION['user_id'];

// Get database connection
$db = new Database();
$conn = $db->getConnection();

// Fetch statistics
$statsQueries = [
    'total_bookings' => "SELECT COUNT(*) as count FROM bookings",
    'total_revenue' => "SELECT SUM(total_price) as total FROM bookings WHERE check_out <= NOW()",
    'total_users' => "SELECT COUNT(*) as count FROM user_accounts",
    'total_reviews' => "SELECT COUNT(*) as count FROM reviews",
    'monthly_bookings' => "SELECT MONTH(check_in) as month, COUNT(*) as count FROM bookings WHERE YEAR(check_in) = YEAR(NOW()) GROUP BY MONTH(check_in) ORDER BY month"
];

$stats = [];
foreach ($statsQueries as $key => $query) {
    $result = $conn->query($query);
    if ($result) {
        $row = $result->fetch_assoc();
        $stats[$key] = $row;
    }
}

// Fetch recent bookings
$recentBookingsSql = "SELECT b.*, r.room_name, u.name FROM bookings b JOIN rooms r ON b.room_id = r.id JOIN user_accounts u ON b.user_id = u.id ORDER BY b.created_at DESC LIMIT 10";
$recentBookingsResult = $conn->query($recentBookingsSql);
$recentBookings = $recentBookingsResult->fetch_all(MYSQLI_ASSOC);

// Fetch all rooms
$roomsSql = "SELECT * FROM rooms";
$roomsResult = $conn->query($roomsSql);
$rooms = $roomsResult->fetch_all(MYSQLI_ASSOC);

// Fetch recent reviews
$reviewsSql = "SELECT r.*, u.name FROM reviews r JOIN user_accounts u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 10";
$reviewsResult = $conn->query($reviewsSql);
$reviews = $reviewsResult->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Villa Soledad</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
            min-height: calc(100vh - 200px);
            margin: 2rem 0;
        }

        .admin-sidebar {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            height: fit-content;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: block;
            padding: 0.8rem 1rem;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: var(--accent-orange);
            color: var(--white);
        }

        .admin-content {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .admin-section {
            display: none;
        }

        .admin-section.active {
            display: block;
        }

        .section-title {
            font-size: 1.8rem;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--accent-orange);
            padding-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            opacity: 0.7;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: var(--primary-blue);
            color: var(--white);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid var(--border-gray);
        }

        tbody tr:hover {
            background-color: var(--bg-light);
        }

        .btn-small {
            padding: 0.4rem 0.8rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit {
            background-color: var(--primary-blue);
            color: var(--white);
        }

        .btn-edit:hover {
            background-color: var(--light-blue);
        }

        .btn-delete {
            background-color: #ef4444;
            color: var(--white);
            margin-left: 0.25rem;
        }

        .btn-delete:hover {
            background-color: #dc2626;
        }

        .chart-container {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .chart-container h3 {
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .review-item {
            background: var(--bg-light);
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--accent-orange);
        }

        .review-item-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .review-item-author {
            font-weight: 600;
            color: var(--primary-blue);
        }

        .review-item-rating {
            color: var(--accent-orange);
        }

        .room-card {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .room-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .room-card-header h3 {
            color: var(--primary-blue);
            margin: 0;
        }

        .price-badge {
            background-color: var(--accent-orange);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
                    Villa Soledad Admin
                </a>
                <nav class="nav-links">
                    <a href="../index.php">View Site</a>
                    <a href="../process_login.php?logout=1" style="color: var(--white); text-decoration: none;">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Admin Container -->
    <div class="container">
        <div class="admin-container">
            <!-- Sidebar -->
            <aside class="admin-sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="menu-link active" data-section="dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                    <li><a href="#" class="menu-link" data-section="rooms"><i class="fas fa-door-open"></i> Manage Rooms</a></li>
                    <li><a href="#" class="menu-link" data-section="bookings"><i class="fas fa-calendar-alt"></i> View Bookings</a></li>
                    <li><a href="#" class="menu-link" data-section="reviews"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="#" class="menu-link" data-section="statistics"><i class="fas fa-bar-chart"></i> Statistics</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="admin-content">
                <!-- Dashboard Section -->
                <div id="dashboard" class="admin-section active">
                    <h2 class="section-title"><i class="fas fa-th-large"></i> Dashboard Overview</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <i class="fas fa-book"></i>
                            <div class="stat-value"><?php echo $stats['total_bookings']['count'] ?? 0; ?></div>
                            <div class="stat-label">Total Bookings</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-peso-sign"></i>
                            <div class="stat-value">₱<?php echo number_format($stats['total_revenue']['total'] ?? 0, 0); ?></div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-users"></i>
                            <div class="stat-value"><?php echo $stats['total_users']['count'] ?? 0; ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-star"></i>
                            <div class="stat-value"><?php echo $stats['total_reviews']['count'] ?? 0; ?></div>
                            <div class="stat-label">Total Reviews</div>
                        </div>
                    </div>

                    <div class="table-container">
                        <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Recent Bookings</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Guest Name</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Total Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentBookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></td>
                                    <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                                    <td>
                                        <button class="btn-small btn-edit">Edit</button>
                                        <button class="btn-small btn-delete">Delete</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Manage Rooms Section -->
                <div id="rooms" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-door-open"></i> Manage Rooms</h2>
                    
                    <button class="btn-primary" style="margin-bottom: 1.5rem;">Add New Room</button>

                    <?php foreach ($rooms as $room): ?>
                    <div class="room-card">
                        <div class="room-card-header">
                            <h3><?php echo htmlspecialchars($room['room_name'] ?? ''); ?></h3>
                            <span class="price-badge">₱<?php echo number_format($room['price'] ?? 0, 2); ?>/night</span>
                        </div>
                        <p style="color: var(--text-light); margin: 0.5rem 0;"><?php echo htmlspecialchars($room['description'] ?? ''); ?></p>
                        <div style="margin-top: 1rem;">
                            <button class="btn-small btn-edit">Edit</button>
                            <button class="btn-small btn-delete">Delete</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- View Bookings Section -->
                <div id="bookings" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-calendar-check"></i> All Bookings</h2>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guest</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Guests</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentBookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo $booking['id']; ?></td>
                                    <td><?php echo htmlspecialchars($booking['name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                                    <td><?php echo date('M d', strtotime($booking['check_in'])); ?></td>
                                    <td><?php echo date('M d', strtotime($booking['check_out'])); ?></td>
                                    <td><?php echo $booking['guests']; ?></td>
                                    <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                                    <td>
                                        <button class="btn-small btn-edit">View</button>
                                        <button class="btn-small btn-delete">Cancel</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div id="reviews" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-comments"></i> Guest Reviews</h2>
                    
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-item-header">
                            <span class="review-item-author"><?php echo htmlspecialchars($review['name']); ?></span>
                            <span class="review-item-rating">
                                <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                    ★
                                <?php endfor; ?>
                            </span>
                        </div>
                        <p style="margin: 0.5rem 0; color: var(--text-dark);"><?php echo htmlspecialchars($review['comment']); ?></p>
                        <small style="color: var(--text-light);"><?php echo date('M d, Y H:i', strtotime($review['created_at'])); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Statistics Section -->
                <div id="statistics" class="admin-section">
                    <h2 class="section-title"><i class="fas fa-bar-chart"></i> Statistics</h2>
                    
                    <div class="chart-container">
                        <h3>Monthly Bookings</h3>
                        <p style="color: var(--text-light);">Showing bookings for the current year</p>
                        <table style="margin-top: 1rem;">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Number of Bookings</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $monthlyData = $conn->query("SELECT MONTH(check_in) as month, COUNT(*) as count FROM bookings WHERE YEAR(check_in) = YEAR(NOW()) GROUP BY MONTH(check_in) ORDER BY month")->fetch_all(MYSQLI_ASSOC);
                                $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                $totalMonthly = array_sum(array_column($monthlyData, 'count'));
                                
                                foreach ($monthlyData as $data):
                                    $percentage = $totalMonthly > 0 ? round(($data['count'] / $totalMonthly) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><?php echo $months[$data['month'] - 1]; ?></td>
                                    <td><?php echo $data['count']; ?></td>
                                    <td>
                                        <div style="background: var(--bg-light); border-radius: 5px; height: 25px; display: flex; align-items: center; padding: 0 0.5rem;">
                                            <div style="background: var(--accent-orange); height: 4px; width: <?php echo $percentage * 2; ?>%; border-radius: 2px;"></div>
                                            <span style="margin-left: 0.5rem; font-size: 0.85rem; color: var(--text-light);"><?php echo $percentage; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="chart-container">
                        <h3>Revenue Summary</h3>
                        <p style="color: var(--text-light);">Total revenue: <strong style="color: var(--accent-orange); font-size: 1.5rem;">₱<?php echo number_format($stats['total_revenue']['total'] ?? 0, 2); ?></strong></p>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 4rem;">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 Villa Soledad Resort Admin Panel. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Admin navigation
        document.querySelectorAll('.menu-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.dataset.section;
                
                // Hide all sections
                document.querySelectorAll('.admin-section').forEach(s => {
                    s.classList.remove('active');
                });
                
                // Remove active from all links
                document.querySelectorAll('.menu-link').forEach(l => {
                    l.classList.remove('active');
                });
                
                // Show selected section
                document.getElementById(section).classList.add('active');
                link.classList.add('active');
            });
        });
    </script>
</body>
</html>