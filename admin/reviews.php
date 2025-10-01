<?php
require_once '../config.php';
include '../includes/functions.php';
include '../includes/header.php';

requireAdmin();

$page_title = 'Manage Reviews';

// Handle review actions (update status, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_review'])) {
        // Update review status
        $review_id = (int)$_POST['review_id'];
        $status = sanitizeInput($_POST['status']);
        
        $sql = "UPDATE reviews SET status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $review_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Review updated successfully!');
        } else {
            setFlashMessage('danger', 'Failed to update review.');
        }
    } elseif (isset($_POST['delete_review'])) {
        // Delete review
        $review_id = (int)$_POST['review_id'];
        
        $sql = "DELETE FROM reviews WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $review_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Review deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete review.');
        }
    }
    
    redirect('reviews.php');
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';
$rating_filter = isset($_GET['rating']) ? (int)$_GET['rating'] : '';

// Build query based on filters
$where_clause = "";
$params = [];
$types = "";

$conditions = [];
if ($status_filter) {
    $conditions[] = "r.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if ($rating_filter) {
    $conditions[] = "r.rating = ?";
    $params[] = $rating_filter;
    $types .= "i";
}

if (!empty($conditions)) {
    $where_clause = "WHERE " . implode(" AND ", $conditions);
}

// Get all reviews with user and vehicle information
$sql = "
    SELECT r.*, u.full_name, u.email, v.brand, v.model, v.year
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN vehicles v ON r.vehicle_id = v.id 
    $where_clause
    ORDER BY r.created_at DESC
";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $reviews = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $reviews = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Get review statistics
$stats = [
    'total' => $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count'],
    'pending' => $conn->query("SELECT COUNT(*) as count FROM reviews WHERE status='pending'")->fetch_assoc()['count'],
    'approved' => $conn->query("SELECT COUNT(*) as count FROM reviews WHERE status='approved'")->fetch_assoc()['count'],
    'rejected' => $conn->query("SELECT COUNT(*) as count FROM reviews WHERE status='rejected'")->fetch_assoc()['count']
];

// Get average rating
$avg_rating = $conn->query("SELECT AVG(rating) as avg FROM reviews WHERE status='approved'")->fetch_assoc()['avg'] ?? 0;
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
                <a class="nav-link" href="purchases.php">
                    <i class="fas fa-shopping-cart"></i> Purchases
                </a>
                <a class="nav-link active" href="reviews.php">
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
                <h1>Manage Reviews</h1>
                <div class="text-end">
                    <h4 class="text-warning">Average Rating: <?php echo number_format($avg_rating, 1); ?>/5</h4>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Reviews</p>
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
                        <h3><?php echo $stats['approved']; ?></h3>
                        <p>Approved</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="admin-card text-center">
                        <div class="stat-icon">
                            <i class="fas fa-times"></i>
                        </div>
                        <h3><?php echo $stats['rejected']; ?></h3>
                        <p>Rejected</p>
                    </div>
                </div>
            </div>
            
            <!-- Filter -->
            <div class="admin-card mb-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Filter by Status</label>
                        <select class="form-select" id="status" name="status" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="rating" class="form-label">Filter by Rating</label>
                        <select class="form-select" id="rating" name="rating" onchange="this.form.submit()">
                            <option value="">All Ratings</option>
                            <option value="5" <?php echo $rating_filter === 5 ? 'selected' : ''; ?>>5 Stars</option>
                            <option value="4" <?php echo $rating_filter === 4 ? 'selected' : ''; ?>>4 Stars</option>
                            <option value="3" <?php echo $rating_filter === 3 ? 'selected' : ''; ?>>3 Stars</option>
                            <option value="2" <?php echo $rating_filter === 2 ? 'selected' : ''; ?>>2 Stars</option>
                            <option value="1" <?php echo $rating_filter === 1 ? 'selected' : ''; ?>>1 Star</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <?php if ($status_filter || $rating_filter): ?>
                            <a href="reviews.php" class="btn btn-outline-secondary">Clear Filters</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Reviews Table -->
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                                <tr>
                                    <td><?php echo $review['id']; ?></td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo htmlspecialchars($review['email']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($review['brand'] . ' ' . $review['model']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo $review['year']; ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-warning">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $review['rating']): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php else: ?>
                                                    <i class="far fa-star"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                            <small>(<?php echo $review['rating']; ?>/5)</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="max-width: 300px;">
                                            <?php 
                                            $review_text = htmlspecialchars($review['review']);
                                            if (strlen($review_text) > 100) {
                                                echo substr($review_text, 0, 100) . '...';
                                            } else {
                                                echo $review_text;
                                            }
                                            ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo getStatusBadgeClass($review['status']); ?>">
                                            <?php echo ucfirst($review['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($review['created_at']); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                            <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $review['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="approved" <?php echo $review['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                <option value="rejected" <?php echo $review['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                            </select>
                                            <input type="hidden" name="update_review" value="1">
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                            <button type="submit" name="delete_review" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Are you sure you want to delete this review?')">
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
