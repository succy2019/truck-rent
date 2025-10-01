<?php
require_once '../config.php';
include '../includes/functions.php';
include '../includes/header.php';

requireAdmin();

$page_title = 'Admin Dashboard';

// Get dashboard statistics
$total_vehicles = $conn->query("SELECT COUNT(*) as count FROM vehicles")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_rentals = $conn->query("SELECT COUNT(*) as count FROM rentals")->fetch_assoc()['count'];
$total_purchases = $conn->query("SELECT COUNT(*) as count FROM purchases")->fetch_assoc()['count'];

// Get recent rentals
$recent_rentals = $conn->query("
    SELECT r.*, u.full_name, v.brand, v.model 
    FROM rentals r 
    JOIN users u ON r.user_id = u.id 
    JOIN vehicles v ON r.vehicle_id = v.id 
    ORDER BY r.created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get recent purchases
$recent_purchases = $conn->query("
    SELECT p.*, u.full_name, v.brand, v.model 
    FROM purchases p 
    JOIN users u ON p.user_id = u.id 
    JOIN vehicles v ON p.vehicle_id = v.id 
    ORDER BY p.created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get low stock vehicles (vehicles that are rented or sold)
$low_stock_vehicles = $conn->query("
    SELECT v.*, c.name as category_name 
    FROM vehicles v 
    JOIN categories c ON v.category_id = c.id 
    WHERE v.status != 'available' 
    ORDER BY v.updated_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid">
    <div class="row">
        <!-- Admin Sidebar -->
        <div class="col-md-2 admin-sidebar">
            <h4 class="text-white mb-4">Admin Panel</h4>
            <nav class="nav flex-column">
                <a class="nav-link active" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="vehicles.php">
                    <i class="fas fa-car"></i> Vehicles
                </a>
                <a class="nav-link" href="categories.php">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a class="nav-link" href="users.php">
                    <i class="fas fa-users"></i> Users
                </a>
                <a class="nav-link" href="rentals.php">
                    <i class="fas fa-calendar"></i> Rentals
                </a>
                <a class="nav-link" href="purchases.php">
                    <i class="fas fa-shopping-cart"></i> Purchases
                </a>
                <a class="nav-link" href="reviews.php">
                    <i class="fas fa-star"></i> Reviews
                </a>
                <a class="nav-link" href="../index.php">
                    <i class="fas fa-home"></i> Frontend
                </a>
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>
        
        <!-- Admin Content -->
        <div class="col-md-10 admin-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Dashboard</h1>
                <div>
                    <span class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</span>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <h3><?php echo $total_vehicles; ?></h3>
                        <p>Total Vehicles</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3><?php echo $total_users; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <h3><?php echo $total_rentals; ?></h3>
                        <p>Total Rentals</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3><?php echo $total_purchases; ?></h3>
                        <p>Total Purchases</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Recent Rentals -->
                <div class="col-md-6">
                    <div class="admin-card">
                        <h4>Recent Rentals</h4>
                        <?php if (count($recent_rentals) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Vehicle</th>
                                            <th>Dates</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_rentals as $rental): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($rental['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></td>
                                                <td>
                                                    <small><?php echo formatDate($rental['start_date']); ?> - <?php echo formatDate($rental['end_date']); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo getStatusBadgeClass($rental['status']); ?>">
                                                        <?php echo ucfirst($rental['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-end">
                                <a href="rentals.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No recent rentals.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Purchases -->
                <div class="col-md-6">
                    <div class="admin-card">
                        <h4>Recent Purchases</h4>
                        <?php if (count($recent_purchases) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Vehicle</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_purchases as $purchase): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($purchase['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($purchase['brand'] . ' ' . $purchase['model']); ?></td>
                                                <td><?php echo formatPrice($purchase['total_price']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo getStatusBadgeClass($purchase['status']); ?>">
                                                        <?php echo ucfirst($purchase['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-end">
                                <a href="purchases.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No recent purchases.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Low Stock Vehicles -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="admin-card">
                        <h4>Unavailable Vehicles (Rented, Sold, or Maintenance)</h4>
                        <?php if (count($low_stock_vehicles) > 0): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Vehicle</th>
                                            <th>Category</th>
                                            <th>Year</th>
                                            <th>Status</th>
                                            <th>Last Updated</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($low_stock_vehicles as $vehicle): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></td>
                                                <td><?php echo htmlspecialchars($vehicle['category_name']); ?></td>
                                                <td><?php echo $vehicle['year']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo getStatusBadgeClass($vehicle['status']); ?>">
                                                        <?php echo ucfirst($vehicle['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo formatDate($vehicle['updated_at']); ?></td>
                                                <td>
                                                    <a href="edit-vehicle.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">All vehicles are currently available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>

<?php include '../includes/footer.php'; ?>
