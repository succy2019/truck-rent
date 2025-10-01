<?php
require_once '../config.php';
include '../includes/functions.php';
include '../includes/header.php';

requireAdmin();

$page_title = 'Add Vehicle';

// Get all categories for dropdown
$categories = getAllCategories($conn);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_vehicle'])) {
        $category_id = (int)$_POST['category_id'];
        $brand = sanitizeInput($_POST['brand']);
        $model = sanitizeInput($_POST['model']);
        $year = (int)$_POST['year'];
        $description = sanitizeInput($_POST['description']);
        $rental_price = (float)$_POST['rental_price'];
        $purchase_price = (float)$_POST['purchase_price'];
        $image_url = sanitizeInput($_POST['image_url']);
        
        $sql = "INSERT INTO vehicles (category_id, brand, model, year, description, rental_price, purchase_price, image_url, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issiddss", $category_id, $brand, $model, $year, $description, $rental_price, $purchase_price, $image_url);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Vehicle added successfully!');
            redirect('vehicles.php');
        } else {
            setFlashMessage('danger', 'Failed to add vehicle.');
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
                <h1>Add New Vehicle</h1>
                <a href="vehicles.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Vehicles
                </a>
            </div>
            
            <!-- Add Vehicle Form -->
            <div class="admin-card">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand">Brand</label>
                                <input type="text" class="form-control" id="brand" name="brand" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="model">Model</label>
                                <input type="text" class="form-control" id="model" name="model" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="year">Year</label>
                                <input type="number" class="form-control" id="year" name="year" min="1900" max="2030" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="rental_price">Rental Price (per day)</label>
                                <input type="number" class="form-control" id="rental_price" name="rental_price" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_price">Purchase Price</label>
                                <input type="number" class="form-control" id="purchase_price" name="purchase_price" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="image_url">Image URL</label>
                                <input type="text" class="form-control" id="image_url" name="image_url" 
                                       placeholder="https://example.com/image.jpg or leave empty for default">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" name="add_vehicle" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Vehicle
                        </button>
                        <a href="vehicles.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            
            <!-- Form Instructions -->
            <div class="admin-card mt-4">
                <h4>Instructions</h4>
                <ul>
                    <li><strong>Brand:</strong> The manufacturer of the vehicle (e.g., Ford, Toyota, Harley-Davidson)</li>
                    <li><strong>Model:</strong> The specific model name (e.g., F-150, Camry, Sportster)</li>
                    <li><strong>Year:</strong> The manufacturing year of the vehicle</li>
                    <li><strong>Category:</strong> Select the appropriate category for the vehicle</li>
                    <li><strong>Rental Price:</strong> Daily rental rate in USD</li>
                    <li><strong>Purchase Price:</strong> Full purchase price in USD</li>
                    <li><strong>Image URL:</strong> Optional. If not provided, a default placeholder image will be used</li>
                    <li><strong>Description:</strong> Detailed description of the vehicle including features, specifications, etc.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
