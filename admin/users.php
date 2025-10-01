<?php
require_once '../config.php';
include '../includes/functions.php';

requireAdmin();

// Handle user actions (edit, delete, toggle status) - BEFORE any HTML output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_user'])) {
        // Update existing user
        $user_id = (int)$_POST['user_id'];
        $full_name = sanitizeInput($_POST['full_name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $role = sanitizeInput($_POST['role']);
        $status = sanitizeInput($_POST['status']);
        
        $sql = "UPDATE users SET full_name=?, email=?, phone=?, user_type=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $role, $user_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'User updated successfully!');
        } else {
            setFlashMessage('danger', 'Failed to update user.');
        }
    } elseif (isset($_POST['delete_user'])) {
        // Delete user
        $user_id = (int)$_POST['user_id'];
        
        // Prevent deletion of admin users
        $check_sql = "SELECT user_type FROM users WHERE id=?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $user_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && $user['user_type'] === 'admin') {
            setFlashMessage('danger', 'Cannot delete admin users.');
        } else {
            // Start transaction to ensure data integrity
            $conn->begin_transaction();
            
            try {
                // Delete user's reviews
                $sql = "DELETE FROM reviews WHERE user_id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                
                // Delete user's rentals
                $sql = "DELETE FROM rentals WHERE user_id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                
                // Delete user's purchases
                $sql = "DELETE FROM purchases WHERE user_id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                
                // Delete the user (user_tokens will be deleted automatically due to ON DELETE CASCADE)
                $sql = "DELETE FROM users WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                
                // Commit the transaction
                $conn->commit();
                setFlashMessage('success', 'User and all related data deleted successfully!');
            } catch (Exception $e) {
                // Roll back the transaction if any error occurs
                $conn->rollback();
                setFlashMessage('danger', 'Failed to delete user: ' . $e->getMessage());
            }
        }
    }
    
    redirect('users.php');
}

$page_title = 'Manage Users';
include '../includes/header.php';

// Get all users
$users = $conn->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM rentals WHERE user_id = u.id) as rental_count,
           (SELECT COUNT(*) FROM purchases WHERE user_id = u.id) as purchase_count
    FROM users u 
    ORDER BY u.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get user for editing (if ID is provided)
$edit_user = null;
if (isset($_GET['edit_id'])) {
    $edit_user_id = (int)$_GET['edit_id'];
    $edit_user = $conn->query("SELECT * FROM users WHERE id = $edit_user_id")->fetch_assoc();
}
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
                <a class="nav-link active" href="users.php">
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
                <h1>Manage Users</h1>
            </div>
            
            <!-- Users Table -->
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Rentals</th>
                                <th>Purchases</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['phone'] ?? ''); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['user_type'] === 'admin' ? 'danger' : 'primary'; ?>">
                                            <?php echo ucfirst($user['user_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    </td>
                                    <td><?php echo $user['rental_count']; ?></td>
                                    <td><?php echo $user['purchase_count']; ?></td>
                                    <td><?php echo formatDate($user['created_at']); ?></td>
                                    <td>
                                        <a href="users.php?edit_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <?php if ($user['user_type'] !== 'admin'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="delete_user" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        <?php endif; ?>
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

<!-- Edit User Modal -->
<?php if ($edit_user): ?>
<div class="modal fade" id="editUserModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <a href="users.php" class="btn-close"></a>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                    <div class="form-group">
                        <label for="edit_full_name">Full Name</label>
                        <input type="text" class="form-control" id="edit_full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($edit_user['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_email">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" 
                               value="<?php echo htmlspecialchars($edit_user['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_phone">Phone</label>
                        <input type="text" class="form-control" id="edit_phone" name="phone" 
                               value="<?php echo htmlspecialchars($edit_user['phone'] ?? ''); ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_role">Role</label>
                                <select class="form-select" id="edit_role" name="role" required>
                                    <option value="customer" <?php echo $edit_user['user_type'] == 'customer' ? 'selected' : ''; ?>>User</option>
                                    <option value="admin" <?php echo $edit_user['user_type'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Status field removed as it doesn't exist in database -->
                        </div>
                    </div>
                    <button type="submit" name="update_user" class="btn btn-primary">Update User</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Auto-show edit modal if editing
<?php if ($edit_user): ?>
document.addEventListener('DOMContentLoaded', function() {
    var editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    editModal.show();
});
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>
