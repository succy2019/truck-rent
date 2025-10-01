<?php
require_once '../config.php';
include '../includes/functions.php';
include '../includes/header.php';

requireAdmin();

$page_title = 'Edit Vehicle';

// Check if vehicle ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    setFlashMessage('danger', 'Vehicle ID is required.');
    redirect('vehicles.php');
}

$vehicle_id = (int)$_GET['id'];

// Get vehicle details
$vehicle = getVehicleById($conn, $vehicle_id);

if (!$vehicle) {
    setFlashMessage('danger', 'Vehicle not found.');
    redirect('vehicles.php');
}

// Get all categories for dropdown
$categories = getAllCategories($conn);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_vehicle'])) {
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
            redirect('vehicles.php');
        } else {
            setFlashMessage('danger', 'Failed to update vehicle.');
        }
    }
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
                <h1>Edit Vehicle</h1>
                <a href="vehicles.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Vehicles
                </a>
            </div>
            
            <!-- Edit Vehicle Form -->
            <div class="admin-card">
                <form method="POST">
                    <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand">Brand</label>
                                <input type="text" class="form-control" id="brand" name="brand" 
                                       value="<?php echo htmlspecialchars($vehicle['brand']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="model">Model</label>
                                <input type="text" class="form-control" id="model" name="model" 
                                       value="<?php echo htmlspecialchars($vehicle['model']); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="year">Year</label>
                                <input type="number" class="form-control" id="year" name="year" 
                                       value="<?php echo $vehicle['year']; ?>" min="1900" max="2030" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo $category['id'] == $vehicle['category_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="available" <?php echo $vehicle['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                                    <option value="rented" <?php echo $vehicle['status'] == 'rented' ? 'selected' : ''; ?>>Rented</option>
                                    <option value="sold" <?php echo $vehicle['status'] == 'sold' ? 'selected' : ''; ?>>Sold</option>
                                    <option value="maintenance" <?php echo $vehicle['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="rental_price">Rental Price (per day)</label>
                                <input type="number" class="form-control" id="rental_price" name="rental_price" 
                                       value="<?php echo $vehicle['rental_price']; ?>" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_price">Purchase Price</label>
                                <input type="number" class="form-control" id="purchase_price" name="purchase_price" 
                                       value="<?php echo $vehicle['purchase_price']; ?>" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($vehicle['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <input type="text" class="form-control" id="image_url" name="image_url" 
                               value="<?php echo htmlspecialchars($vehicle['image_url']); ?>"
                               placeholder="https://example.com/image.jpg or leave empty for default">
                    </div>
                    
                    <!-- Current Image Preview -->
                    <div class="form-group">
                        <label>Current Image</label>
                        <div>
                            <img src="<?php echo getVehicleImage($vehicle); ?>" alt="Vehicle Image" 
                                 style="max-width: 200px; max-height: 150px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" name="update_vehicle" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Vehicle
                        </button>
                        <a href="vehicles.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            
            <!-- Vehicle Information -->
            <div class="admin-card mt-4">
                <h4>Vehicle Information</h4>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Vehicle ID:</th>
                                <td><?php echo $vehicle['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td><?php echo htmlspecialchars($vehicle['category_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td><?php echo formatDate($vehicle['created_at']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th>Last Updated:</th>
                                <td><?php echo formatDate($vehicle['updated_at']); ?></td>
                            </tr>
                            <tr>
                                <th>Current Status:</th>
                                <td>
                                    <span class="badge bg-<?php echo getStatusBadgeClass($vehicle['status']); ?>">
                                        <?php echo ucfirst($vehicle['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Image URL:</th>
                                <td>
                                    <small><?php echo htmlspecialchars($vehicle['image_url'] ?: 'Default image'); ?></small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
