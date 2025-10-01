<?php
require_once '../config.php';
include '../includes/functions.php';
include '../includes/header.php';

requireAdmin();

$page_title = 'Manage Rentals';

// Handle rental actions (update status, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_rental'])) {
        // Update rental status
        $rental_id = (int)$_POST['rental_id'];
        $status = sanitizeInput($_POST['status']);
        
        $sql = "UPDATE rentals SET status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $rental_id);
        
        if ($stmt->execute()) {
            // If rental is completed or cancelled, update vehicle status to available
            if ($status === 'completed' || $status === 'cancelled') {
                $vehicle_sql = "UPDATE vehicles SET status='available' WHERE id=(SELECT vehicle_id FROM rentals WHERE id=?)";
                $vehicle_stmt = $conn->prepare($vehicle_sql);
                $vehicle_stmt->bind_param("i", $rental_id);
                $vehicle_stmt->execute();
            }
            
            setFlashMessage('success', 'Rental updated successfully!');
        } else {
            setFlashMessage('danger', 'Failed to update rental.');
        }
    } elseif (isset($_POST['delete_rental'])) {
        // Delete rental
        $rental_id = (int)$_POST['rental_id'];
        
        // Get vehicle ID before deletion
        $vehicle_sql = "SELECT vehicle_id FROM rentals WHERE id=?";
        $vehicle_stmt = $conn->prepare($vehicle_sql);
        $vehicle_stmt->bind_param("i", $rental_id);
        $vehicle_stmt->execute();
        $vehicle_result = $vehicle_stmt->get_result();
        $vehicle_data = $vehicle_result->fetch_assoc();
        
        $sql = "DELETE FROM rentals WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $rental_id);
        
        if ($stmt->execute()) {
            // Update vehicle status to available
            if ($vehicle_data) {
                $update_vehicle_sql = "UPDATE vehicles SET status='available' WHERE id=?";
                $update_vehicle_stmt = $conn->prepare($update_vehicle_sql);
                $update_vehicle_stmt->bind_param("i", $vehicle_data['vehicle_id']);
                $update_vehicle_stmt->execute();
            }
            
            setFlashMessage('success', 'Rental deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete rental.');
        }
    }
    
    redirect('rentals.php');
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';

// Build query based on filters
$where_clause = "";
$params = [];
$types = "";

if ($status_filter) {
    $where_clause = "WHERE r.status = ?";
    $params[] = $status_filter;
    $types = "s";
}

// Get all rentals with user and vehicle information
$sql = "
    SELECT r.*, u.full_name, u.email, v.brand, v.model, v.year, c.name as category_name
    FROM rentals r 
    JOIN users u ON r.user_id = u.id 
    JOIN vehicles v ON r.vehicle_id = v.id 
    JOIN categories c ON v.category_id = c.id 
    $where_clause
    ORDER BY r.created_at DESC
";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $rentals = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $rentals = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Get rental statistics
$stats = [
    'total' => $conn->query("SELECT COUNT(*) as count FROM rentals")->fetch_assoc()['count'],
    'active' => $conn->query("SELECT COUNT(*) as count FROM rentals WHERE status='active'")->fetch_assoc()['count'],
    'completed' => $conn->query("SELECT COUNT(*) as count FROM rentals WHERE status='completed'")->fetch_assoc()['count'],
    'cancelled' => $conn->query("SELECT COUNT(*) as count FROM rentals WHERE status='cancelled'")->fetch_assoc()['count']
];
?>

<div class="container-fluid">
    <div class="row">
        <!-- Admin Sidebar -->
        <div class="col-md-2 admin-sidebar">
            <h4 class="text-white mb-4">Admin Panel</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="dashboard.php">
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
                <a class="nav-link active" href="rentals.php">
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
                <h1>Manage Rentals</h1>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Rentals</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-play"></i>
                        </div>
                        <h3><?php echo $stats['active']; ?></h3>
                        <p>Active</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <h3><?php echo $stats['completed']; ?></h3>
                        <p>Completed</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-times"></i>
                        </div>
                        <h3><?php echo $stats['cancelled']; ?></h3>
                        <p>Cancelled</p>
                    </div>
                </div>
            </div>
            
            <!-- Filter -->
            <div class="admin-card mb-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="status" class="form-label">Filter by Status</label>
                        <select class="form-select" id="status" name="status" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <?php if ($status_filter): ?>
                            <a href="rentals.php" class="btn btn-outline-secondary">Clear Filter</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Rentals Table -->
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Dates</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rentals as $rental): ?>
                                <tr>
                                    <td><?php echo $rental['id']; ?></td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($rental['full_name']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo htmlspecialchars($rental['email']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo $rental['year'] . ' ' . htmlspecialchars($rental['category_name']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small><strong>Start:</strong> <?php echo formatDate($rental['start_date']); ?></small>
                                            <br>
                                            <small><strong>End:</strong> <?php echo formatDate($rental['end_date']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo formatPrice($rental['total_price']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getStatusBadgeClass($rental['status']); ?>">
                                            <?php echo ucfirst($rental['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($rental['created_at']); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                            <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $rental['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="active" <?php echo $rental['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                <option value="completed" <?php echo $rental['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $rental['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_rental" value="1">
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                            <button type="submit" name="delete_rental" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Are you sure you want to delete this rental?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
