<?php
require_once 'config.php';
include 'includes/functions.php';
include 'includes/header.php';

$page_title = 'All Vehicles';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search_query = isset($_GET['query']) ? sanitizeInput($_GET['query']) : null;
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$sort_by = isset($_GET['sort']) ? sanitizeInput($_GET['sort']) : 'newest';

// Get vehicles based on filters
if ($search_query) {
    $vehicles = searchVehicles($conn, $search_query, $category_id);
} elseif ($category_id) {
    $vehicles = getVehiclesByCategory($conn, $category_id, 50);
} else {
    $vehicles = getFeaturedVehicles($conn, 50);
}

// Apply price filters
if ($min_price !== null || $max_price !== null) {
    $vehicles = array_filter($vehicles, function($vehicle) use ($min_price, $max_price) {
        $price = $vehicle['rental_price'];
        if ($min_price !== null && $price < $min_price) return false;
        if ($max_price !== null && $price > $max_price) return false;
        return true;
    });
}

// Sort vehicles
switch ($sort_by) {
    case 'price_low':
        usort($vehicles, function($a, $b) {
            return $a['rental_price'] <=> $b['rental_price'];
        });
        break;
    case 'price_high':
        usort($vehicles, function($a, $b) {
            return $b['rental_price'] <=> $a['rental_price'];
        });
        break;
    case 'name':
        usort($vehicles, function($a, $b) {
            return strcmp($a['brand'] . ' ' . $a['model'], $b['brand'] . ' ' . $b['model']);
        });
        break;
    case 'newest':
    default:
        // Already sorted by newest by default
        break;
}

// Get categories for filter
$categories = getAllCategories($conn);
?>

<div class="container">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3">
            <div class="filter-sidebar">
                <h3>Filters</h3>
                
                <!-- Search Form -->
                <form method="GET" class="mb-4">
                    <div class="form-group">
                        <input type="text" name="query" class="form-control" 
                               placeholder="Search vehicles..." 
                               value="<?php echo htmlspecialchars($search_query ?? ''); ?>">
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Price Range Filter -->
                    <div class="form-group">
                        <label>Price Range (per day)</label>
                        <div class="row">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control" 
                                       placeholder="Min" min="0" step="0.01"
                                       value="<?php echo htmlspecialchars($min_price ?? ''); ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control" 
                                       placeholder="Max" min="0" step="0.01"
                                       value="<?php echo htmlspecialchars($max_price ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sort Filter -->
                    <div class="form-group">
                        <label>Sort By</label>
                        <select name="sort" class="form-control">
                            <option value="newest" <?php echo $sort_by == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="price_low" <?php echo $sort_by == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort_by == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name" <?php echo $sort_by == 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </form>
                
                <a href="vehicles.php" class="btn btn-outline-secondary w-100">Clear Filters</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <div class="vehicles-header">
                <h2>
                    <?php 
                    if ($search_query) {
                        echo 'Search Results for: "' . htmlspecialchars($search_query) . '"';
                    } elseif ($category_id) {
                        $category = array_filter($categories, function($cat) use ($category_id) {
                            return $cat['id'] == $category_id;
                        });
                        $category_name = !empty($category) ? reset($category)['name'] : '';
                        echo htmlspecialchars($category_name) . ' Vehicles';
                    } else {
                        echo 'All Vehicles';
                    }
                    ?>
                </h2>
                <p class="text-muted"><?php echo count($vehicles); ?> vehicles found</p>
            </div>
            
            <!-- View Options -->
            <div class="view-options mb-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="setView('grid')">
                                <i class="fas fa-th"></i> Grid
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="setView('list')">
                                <i class="fas fa-list"></i> List
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary" onclick="setSort('newest')">
                                <i class="fas fa-clock"></i> Newest
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setSort('price_low')">
                                <i class="fas fa-dollar-sign"></i> Price Low
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setSort('price_high')">
                                <i class="fas fa-dollar-sign"></i> Price High
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Vehicles Grid -->
            <div class="vehicles-grid" id="vehicles-grid">
                <div class="row">
                    <?php if (empty($vehicles)): ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h4>No vehicles found</h4>
                                <p>Try adjusting your filters or search criteria.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="vehicle-card">
                                    <div class="vehicle-image">
                                        <img src="<?php echo getVehicleImage($vehicle); ?>" 
                                             alt="<?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>"
                                             class="img-fluid">
                                        <div class="vehicle-status">
                                            <span class="badge bg-<?php echo getStatusBadgeClass($vehicle['status']); ?>">
                                                <?php echo ucfirst($vehicle['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="vehicle-info">
                                        <h3><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h3>
                                        <p class="vehicle-year"><?php echo $vehicle['year']; ?></p>
                                        <p class="vehicle-category">
                                            <i class="fas fa-<?php echo getCategoryIcon($vehicle['category_name']); ?>"></i>
                                            <?php echo htmlspecialchars($vehicle['category_name']); ?>
                                        </p>
                                        <p class="vehicle-description"><?php echo htmlspecialchars(substr($vehicle['description'], 0, 100)) . '...'; ?></p>
                                        <div class="vehicle-price">
                                            <span class="price-label">Rental Price:</span>
                                            <span class="price-value"><?php echo formatPrice($vehicle['rental_price']); ?>/day</span>
                                        </div>
                                        <div class="vehicle-actions">
                                            <a href="vehicle-details.php?id=<?php echo $vehicle['id']; ?>" 
                                               class="btn btn-primary">View Details</a>
                                            <a href="vehicle-details.php?id=<?php echo $vehicle['id']; ?>#rental-form" 
                                               class="btn btn-outline-primary">Rent Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setView(view) {
    // Placeholder for view switching functionality
    console.log('Setting view to: ' + view);
}

function setSort(sort) {
    // Placeholder for sorting functionality
    console.log('Setting sort to: ' + sort);
}
</script>

<?php include 'includes/footer.php'; ?>
