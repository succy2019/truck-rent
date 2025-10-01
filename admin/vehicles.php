<?php
require_once '../config.php';
include '../includes/functions.php';
include '../includes/header.php';

requireAdmin();

$page_title = 'Manage Vehicles';

// Handle vehicle actions (edit, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_vehicle'])) {
        // Update existing vehicle
        $vehicle_id = (int)$_POST['vehicle_id'];
        $category_id = (int)$_POST['category_id'];
        $brand = sanitizeInput($_POST['brand']);
        $model = sanitizeInput($_POST['model']);
        $year = (int)$_POST['year'];
        $description = sanitizeInput($_POST['description']);
        $rental_price = (float)$_POST['rental_price'];
        $purchase_price = (float)$_POST['purchase_price'];
        $status = sanitizeInput($_POST['status']);
        $image_url = sanitizeInput($_POST['image_url']);
        
        $sql = "UPDATE vehicles SET category_id=?, brand=?, model=?, year=?, description=?, rental_price=?, purchase_price=?, status=?, image_url=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issiddsssi", $category_id, $brand, $model, $year, $description, $rental_price, $purchase_price, $status, $image_url, $vehicle_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Vehicle updated successfully!');
        } else {
            setFlashMessage('danger', 'Failed to update vehicle.');
        }
    } elseif (isset($_POST['delete_vehicle'])) {
        // Delete vehicle
        $vehicle_id = (int)$_POST['vehicle_id'];
        
        $sql = "DELETE FROM vehicles WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $vehicle_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Vehicle deleted successfully!');
        } else {
            setFlashMessage('danger', 'Failed to delete vehicle.');
        }
    }
    
    redirect('vehicles.php');
}

// Get all vehicles
$vehicles = getAllVehicles($conn, 100);

// Get all categories for dropdown
$categories = getAllCategories($conn);

// Get vehicle for editing (if ID is provided)
$edit_vehicle = null;
if (isset($_GET['edit_id'])) {
    $edit_vehicle = getVehicleById($conn, (int)$_GET['edit_id']);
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
                <a class="nav-link active" href="vehicles.php">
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
                <h1>Manage Vehicles</h1>
                <a href="add-vehicle.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Vehicle
                </a>
            </div>
            
            <!-- Vehicles Table -->
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Vehicle</th>
                                <th>Category</th>
                                <th>Year</th>
                                <th>Rental Price</th>
                                <th>Purchase Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vehicles as $vehicle): ?>
                                <tr>
                                    <td><?php echo $vehicle['id']; ?></td>
                                    <td>
                                        <img src="<?php echo getVehicleImage($vehicle); ?>" alt="Vehicle" style="width: 50px; height: 40px; object-fit: cover;">
                                    </td>
                                    <td><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></td>
                                    <td><?php echo htmlspecialchars($vehicle['category_name']); ?></td>
                                    <td><?php echo $vehicle['year']; ?></td>
                                    <td><?php echo formatPrice($vehicle['rental_price']); ?></td>
                                    <td><?php echo formatPrice($vehicle['purchase_price']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getStatusBadgeClass($vehicle['status']); ?>">
                                            <?php echo ucfirst($vehicle['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="vehicles.php?edit_id=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['id']; ?>">
                                            <button type="submit" name="delete_vehicle" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Are you sure you want to delete this vehicle?')">
                                                <i class="fas fa-trash"></i> Delete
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

<!-- Edit Vehicle Modal -->
<?php if ($edit_vehicle): ?>
<div class="modal fade" id="editVehicleModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Vehicle</h5>
                <a href="vehicles.php" class="btn-close"></a>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="vehicle_id" value="<?php echo $edit_vehicle['id']; ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_brand">Brand</label>
                                <input type="text" class="form-control" id="edit_brand" name="brand" 
                                       value="<?php echo htmlspecialchars($edit_vehicle['brand']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_model">Model</label>
                                <input type="text" class="form-control" id="edit_model" name="model" 
                                       value="<?php echo htmlspecialchars($edit_vehicle['model']); ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="edit_year">Year</label>
                                <input type="number" class="form-control" id="edit_year" name="year" 
                                       value="<?php echo $edit_vehicle['year']; ?>" min="1900" max="2030" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="edit_category_id">Category</label>
                                <select class="form-select" id="edit_category_id" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo $category['id'] == $edit_vehicle['category_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="available" <?php echo $edit_vehicle['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                                    <option value="rented" <?php echo $edit_vehicle['status'] == 'rented' ? 'selected' : ''; ?>>Rented</option>
                                    <option value="sold" <?php echo $edit_vehicle['status'] == 'sold' ? 'selected' : ''; ?>>Sold</option>
                                    <option value="maintenance" <?php echo $edit_vehicle['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_rental_price">Rental Price (per day)</label>
                                <input type="number" class="form-control" id="edit_rental_price" name="rental_price" 
                                       value="<?php echo $edit_vehicle['rental_price']; ?>" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_purchase_price">Purchase Price</label>
                                <input type="number" class="form-control" id="edit_purchase_price" name="purchase_price" 
                                       value="<?php echo $edit_vehicle['purchase_price']; ?>" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="edit_description">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"><?php echo htmlspecialchars($edit_vehicle['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit_image_url">Image URL</label>
                        <input type="text" class="form-control" id="edit_image_url" name="image_url" 
                               value="<?php echo htmlspecialchars($edit_vehicle['image_url']); ?>"
                               placeholder="https://example.com/image.jpg or leave empty for default">
                    </div>
                    <button type="submit" name="update_vehicle" class="btn btn-primary">Update Vehicle</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Auto-show edit modal if editing
<?php if ($edit_vehicle): ?>
document.addEventListener('DOMContentLoaded', function() {
    var editModal = new bootstrap.Modal(document.getElementById('editVehicleModal'));
    editModal.show();
});
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>
