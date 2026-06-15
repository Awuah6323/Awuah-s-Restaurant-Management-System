<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin_login.php');
    exit();
}

// Set the active page for dynamic navigation highlighting
$active_page = basename($_SERVER['PHP_SELF']);

include 'db_connect.php';

// Fetch quick stats
$total_customers = $conn->query("SELECT COUNT(*) as c FROM Customers")->fetch_assoc()['c'] ?? 0;
$total_orders    = $conn->query("SELECT COUNT(*) as c FROM Orders")->fetch_assoc()['c'] ?? 0;
$pending_orders  = $conn->query("SELECT COUNT(*) as c FROM Orders WHERE status='pending'")->fetch_assoc()['c'] ?? 0;
$total_revenue   = $conn->query("SELECT COALESCE(SUM(total),0) as t FROM Orders WHERE status='completed'")->fetch_assoc()['t'] ?? 0;
$total_reviews   = $conn->query("SELECT COUNT(*) as c FROM Reviews")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-nav {
            background: linear-gradient(135deg, #0d0d0d, #1a1a1a) !important;
            border-bottom: 1px solid rgba(200,169,110,.15);
        }
        .admin-nav .navbar-brand {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            color: #c8a96e !important;
        }
        .admin-nav .nav-link {
            color: #ccc !important;
            font-size: .82rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: .5rem .8rem !important;
            transition: color .2s;
        }
        .admin-nav .nav-link:hover,
        .admin-nav .nav-item.active .nav-link {
            color: #c8a96e !important;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.2rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #181818;
            border: 1px solid rgba(200,169,110,.12);
            border-radius: 14px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all .35s cubic-bezier(.22,1,.36,1);
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,.3);
            border-color: rgba(200,169,110,.25);
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .stat-icon.customers { background: rgba(66,165,245,.15); color: #42a5f5; }
        .stat-icon.orders    { background: rgba(200,169,110,.15); color: #c8a96e; }
        .stat-icon.pending   { background: rgba(255,152,0,.15);   color: #ff9800; }
        .stat-icon.revenue   { background: rgba(76,175,80,.15);   color: #4caf50; }
        .stat-icon.reviews   { background: rgba(171,71,188,.15);  color: #ab47bc; }

        .stat-info h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: #e8e8e8;
        }
        .stat-info p {
            margin: 0;
            color: #999;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }
        .quick-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .6rem;
            padding: 1.5rem 1rem;
            background: rgba(200,169,110,.04);
            border: 1px solid rgba(200,169,110,.1);
            border-radius: 14px;
            text-decoration: none;
            color: #ccc;
            transition: all .35s cubic-bezier(.22,1,.36,1);
        }
        .quick-action:hover {
            background: rgba(200,169,110,.1);
            border-color: rgba(200,169,110,.25);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(200,169,110,.1);
            color: #c8a96e;
            text-decoration: none;
        }
        .quick-action i {
            font-size: 1.5rem;
            color: #c8a96e;
        }
        .quick-action span {
            font-weight: 600;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .section-label {
            color: #c8a96e;
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            border: 1px solid rgba(200,169,110,.15);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
        }
        .welcome-banner h2 {
            color: #c8a96e;
            font-family: 'Playfair Display', serif;
            margin-bottom: .5rem;
        }
        .welcome-banner p {
            color: #999;
            margin: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg admin-nav">
        <a class="navbar-brand" href="#">
            <i class="fas fa-crown" style="margin-right:.5rem;"></i>Admin Panel
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item <?php echo ($active_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li class="nav-item <?php echo ($active_page == 'inventory.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="inventory.php"><i class="fas fa-boxes-stacked"></i> Inventory</a>
                </li>
                <li class="nav-item <?php echo ($active_page == 'admin_reservations.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="admin_reservations.php"><i class="fas fa-calendar"></i> Reservations</a>
                </li>
                <li class="nav-item <?php echo ($active_page == 'admin_reports.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="admin_reports.php"><i class="fas fa-chart-line"></i> Reports</a>
                </li>
                <li class="nav-item <?php echo ($active_page == 'admin_order_list.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="admin_order_list.php"><i class="fas fa-receipt"></i> Orders</a>
                </li>
                <li class="nav-item <?php echo ($active_page == 'admin_customers.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="admin_customers.php"><i class="fas fa-users"></i> Customers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php" style="color:#ef5350 !important;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container" style="padding-top: 2rem; padding-bottom: 3rem;">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h2>Welcome, Admin</h2>
            <p>Manage operations, track orders, and monitor restaurant performance from one place.</p>
        </div>

        <!-- Stats Grid -->
        <h5 class="section-label">Overview</h5>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon customers"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h4><?php echo number_format($total_customers); ?></h4>
                    <p>Total Customers</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orders"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-info">
                    <h4><?php echo number_format($total_orders); ?></h4>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h4><?php echo number_format($pending_orders); ?></h4>
                    <p>Pending Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon revenue"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info">
                    <h4>$<?php echo number_format($total_revenue, 2); ?></h4>
                    <p>Total Revenue</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon reviews"><i class="fas fa-star"></i></div>
                <div class="stat-info">
                    <h4><?php echo number_format($total_reviews); ?></h4>
                    <p>Reviews</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <h5 class="section-label" style="margin-top:1.5rem;">Quick Actions</h5>
        <div class="quick-actions">
            <a href="admin_order_list.php" class="quick-action">
                <i class="fas fa-receipt"></i>
                <span>Manage Orders</span>
            </a>
            <a href="admin_customers.php" class="quick-action">
                <i class="fas fa-user-gear"></i>
                <span>Manage Customers</span>
            </a>
            <a href="add_item.php" class="quick-action">
                <i class="fas fa-plus-circle"></i>
                <span>Add Menu Item</span>
            </a>
            <a href="inventory.php" class="quick-action">
                <i class="fas fa-boxes-stacked"></i>
                <span>Check Inventory</span>
            </a>
            <a href="admin_reports.php" class="quick-action">
                <i class="fas fa-chart-bar"></i>
                <span>View Reports</span>
            </a>
            <a href="admin_reviews.php" class="quick-action">
                <i class="fas fa-comments"></i>
                <span>View Reviews</span>
            </a>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p>&copy; <?php echo date("Y"); ?> Awuah's Restaurant — Admin Panel</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
