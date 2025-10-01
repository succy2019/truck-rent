<?php
require_once '../config.php';
include '../includes/functions.php';

requireAdmin();

$page_title = 'Manage Purchases';

// Handle purchase actions (update status, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_purchase'])) {
        // Update purchase status
        $purchase_id = (int)$_POST['purchase_id'];
        $status = sanitizeInput($_POST['status']);
        
        $sql = "UPDATE purchases SET status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $purchase_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Purchase updated successfully!');
        } else {
            setFlashMessage('danger', 'Failed to update purchase.');
        }
    } elseif (isset($_POST['delete_purchase'])) {
        // Delete purchase
        $purchase_id = (int)$_POST['purchase_id'];
        
        $sql = "DELETE FROM purchases WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $purchase_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Purchase deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete purchase.');
        }
    }
    
    redirect('purchases.php');
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';

// Build query based on filters
$where_clause = "";
$params = [];
$types = "";

if ($status_filter) {
    $where_clause = "WHERE p.status = ?";
    $params[] = $status_filter;
    $types = "s";
}

// Get all purchases with user and vehicle information
$sql = "
    SELECT p.*, u.full_name, u.email, v.brand, v.model, v.year, c.name as category_name
    FROM purchases p 
    JOIN users u ON p.user_id = u.id 
    JOIN vehicles v ON p.vehicle_id = v.id 
    JOIN categories c ON v.category_id = c.id 
    $where_clause
    ORDER BY p.created_at DESC
";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $purchases = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $purchases = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Get purchase statistics
$stats = [
    'total' => $conn->query("SELECT COUNT(*) as count FROM purchases")->fetch_assoc()['count'],
    'pending' => $conn->query("SELECT COUNT(*) as count FROM purchases WHERE status='pending'")->fetch_assoc()['count'],
    'completed' => $conn->query("SELECT COUNT(*) as count FROM purchases WHERE status='completed'")->fetch_assoc()['count'],
    'cancelled' => $conn->query("SELECT COUNT(*) as count FROM purchases WHERE status='cancelled'")->fetch_assoc()['count']
];

// Get total revenue
$total_revenue = $conn->query("SELECT SUM(total_price) as total FROM purchases WHERE status='completed'")->fetch_assoc()['total'] ?? 0;

// Include header after all processing is done
include '../includes/header.php';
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
                <a class="nav-link" href="rentals.php">
                    <i class="fas fa-calendar"></i> Rentals
                </a>
                <a class="nav-link active" href="purchases.php">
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
                <h1>Manage Purchases</h1>
                <div class="text-end">
                    <h4 class="text-success">Total Revenue: <?php echo formatPrice($total_revenue); ?></h4>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Purchases</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3><?php echo $stats['pending']; ?></h3>
                        <p>Pending</p>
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
                            <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <?php if ($status_filter): ?>
                            <a href="purchases.php" class="btn btn-outline-secondary">Clear Filter</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Purchases Table -->
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Purchase Date</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($purchases as $purchase): ?>
                                <tr>
                                    <td><?php echo $purchase['id']; ?></td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($purchase['full_name']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo htmlspecialchars($purchase['email']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($purchase['brand'] . ' ' . $purchase['model']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo $purchase['year'] . ' ' . htmlspecialchars($purchase['category_name']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo formatDate($purchase['created_at']); ?></td>
                                    <td><?php echo formatPrice($purchase['total_price']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getStatusBadgeClass($purchase['status']); ?>">
                                            <?php echo ucfirst($purchase['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($purchase['created_at']); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="purchase_id" value="<?php echo $purchase['id']; ?>">
                                            <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $purchase['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="completed" <?php echo $purchase['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $purchase['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_purchase" value="1">
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="purchase_id" value="<?php echo $purchase['id']; ?>">
                                            <button type="submit" name="delete_purchase" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Are you sure you want to delete this purchase?')">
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
