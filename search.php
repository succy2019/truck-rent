<?php
require_once 'config.php';
include 'includes/functions.php';
include 'includes/header.php';

$page_title = 'Search Results';

$search_query = isset($_GET['query']) ? sanitizeInput($_GET['query']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

if (empty($search_query)) {
    setFlashMessage('warning', 'Please enter a search term.');
    redirect('index.php');
}

// Get search results
$vehicles = searchVehicles($conn, $search_query, $category_id);

// Get categories for filter display
$categories = getAllCategories($conn);
?>

<div class="container">
    <div class="search-results-header">
        <h1>Search Results</h1>
        <p class="text-muted">
            Searching for "<?php echo htmlspecialchars($search_query); ?>"
            <?php if ($category_id): ?>
                in <?php 
                $category = array_filter($categories, function($cat) use ($category_id) {
                    return $cat['id'] == $category_id;
                });
                echo !empty($category) ? reset($category)['name'] : '';
                ?>
            <?php endif; ?>
        </p>
        <p class="text-muted"><?php echo count($vehicles); ?> vehicles found</p>
    </div>
    
    <?php if (count($vehicles) > 0): ?>
        <div class="vehicles-grid">
            <?php foreach ($vehicles as $vehicle): ?>
                <div class="vehicle-card">
                    <div class="vehicle-image">
                        <img src="<?php echo getVehicleImage($vehicle); ?>" 
                             alt="<?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>">
                        <div class="vehicle-status <?php echo $vehicle['status']; ?>">
                            <?php echo ucfirst($vehicle['status']); ?>
                        </div>
                    </div>
                    <div class="vehicle-info">
                        <h3><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h3>
                        <p class="vehicle-year"><?php echo $vehicle['year']; ?> • <?php echo htmlspecialchars($vehicle['category_name']); ?></p>
                        <p class="vehicle-description"><?php echo substr(htmlspecialchars($vehicle['description']), 0, 100) . '...'; ?></p>
                        <div class="vehicle-prices">
                            <div class="rental-price">
                                <span class="label">Rent:</span>
                                <span class="price">$<?php echo number_format($vehicle['rental_price'], 2); ?>/day</span>
                            </div>
                            <div class="purchase-price">
                                <span class="label">Buy:</span>
                                <span class="price">$<?php echo number_format($vehicle['purchase_price'], 2); ?></span>
                            </div>
                        </div>
                        <div class="vehicle-actions">
                            <a href="vehicle-details.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-search-results">
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h3>No vehicles found</h3>
                <p class="text-muted">No vehicles match your search criteria "<?php echo htmlspecialchars($search_query); ?>".</p>
                <div class="suggestions mt-4">
                    <h5>Suggestions:</h5>
                    <ul class="list-unstyled">
                        <li>• Check your spelling</li>
                        <li>• Try more general keywords</li>
                        <li>• Try different search terms</li>
                        <li>• Browse all vehicles instead</li>
                    </ul>
                </div>
                <div class="mt-4">
                    <a href="vehicles.php" class="btn btn-primary">Browse All Vehicles</a>
                    <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Search Again -->
    <div class="search-again-section mt-5">
        <div class="text-center">
            <h4>Search Again</h4>
            <form method="GET" action="search.php" class="search-form-inline">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" name="query" 
                                   placeholder="Search vehicles..." 
                                   value="<?php echo htmlspecialchars($search_query); ?>" required>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Popular Searches -->
    <div class="popular-searches mt-5">
        <div class="text-center">
            <h4>Popular Searches</h4>
            <div class="popular-tags">
                <?php
                $popular_searches = ['truck', 'motorcycle', 'tractor', 'RV', 'Jeep', 'Ford', 'Harley', 'John Deere'];
                foreach ($popular_searches as $search):
                ?>
                    <a href="search.php?query=<?php echo urlencode($search); ?>" class="btn btn-outline-secondary btn-sm m-1">
                        <?php echo htmlspecialchars($search); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.search-results-header {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #dee2e6;
}

.no-search-results {
    background: #f8f9fa;
    border-radius: 10px;
    margin: 40px 0;
}

.suggestions {
    max-width: 400px;
    margin: 0 auto;
    text-align: left;
}

.suggestions ul {
    color: #6c757d;
}

.search-form-inline .input-group {
    max-width: 600px;
    margin: 0 auto;
}

.popular-tags {
    margin-top: 20px;
}

.popular-tags .btn {
    border-radius: 20px;
}
</style>

<?php include 'includes/footer.php'; ?>
