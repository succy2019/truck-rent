<?php
require_once 'config.php';
include 'includes/functions.php';
include 'includes/header.php';

// Get featured vehicles (limit 6)
$featured_vehicles = getFeaturedVehicles($conn, 6);

// Get all categories
$categories = getAllCategories($conn);
?>

<div class="hero-section">
    <div class="container">
        <h1>Welcome to Truck & Vehicle Rental</h1>
        <p>Your trusted partner for vehicle rentals and sales</p>
        <div class="search-bar">
            <form action="search.php" method="GET">
                <input type="text" name="query" placeholder="Search for vehicles..." required>
                <select name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <!-- Categories Section -->
    <section class="categories-section">
        <h2>Vehicle Categories</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-<?php getCategoryIcon($category['name']); ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                    <a href="vehicles.php?category=<?php echo $category['id']; ?>" class="btn">View Vehicles</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Featured Vehicles Section -->
    <section class="featured-section">
        <h2>Featured Vehicles</h2>
        <div class="vehicles-grid">
            <?php if (count($featured_vehicles) > 0): ?>
                <?php foreach ($featured_vehicles as $vehicle): ?>
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="<?php echo getVehicleImage($vehicle); ?>" alt="<?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>">
                            <div class="vehicle-status <?php echo $vehicle['status']; ?>">
                                <?php echo ucfirst($vehicle['status']); ?>
                            </div>
                        </div>
                        <div class="vehicle-info">
                            <h3><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h3>
                            <p class="vehicle-year"><?php echo $vehicle['year']; ?></p>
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
            <?php else: ?>
                <p>No featured vehicles available at the moment.</p>
            <?php endif; ?>
        </div>
        <div class="text-center">
            <a href="vehicles.php" class="btn btn-large">View All Vehicles</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <h2>Why Choose Us?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-car"></i>
                <h3>Wide Selection</h3>
                <p>Choose from a variety of trucks, motorcycles, tractors, RVs, and more.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-dollar-sign"></i>
                <h3>Competitive Prices</h3>
                <p>Best rental and purchase prices in the market with flexible payment options.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Secure & Reliable</h3>
                <p>All vehicles are regularly maintained and insured for your safety.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Our customer support team is available around the clock to assist you.</p>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
