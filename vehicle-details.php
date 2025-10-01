<?php
require_once 'config.php';
include 'includes/functions.php';

$vehicle_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($vehicle_id === 0) {
    setFlashMessage('danger', 'Invalid vehicle ID.');
    redirect('vehicles.php');
}

$vehicle = getVehicleById($conn, $vehicle_id);

if (!$vehicle) {
    setFlashMessage('danger', 'Vehicle not found.');
    redirect('vehicles.php');
}

$page_title = $vehicle['brand'] . ' ' . $vehicle['model'] . ' - Details';

// Handle POST form submissions before any HTML output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['rental_submit'])) {
        requireLogin();
        
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        
        $errors = [];
        
        if (empty($start_date) || empty($end_date)) {
            $errors[] = 'Please select both start and end dates.';
        }
        
        if (strtotime($start_date) >= strtotime($end_date)) {
            $errors[] = 'End date must be after start date.';
        }
        
        if (empty($errors)) {
            $days = ceil((strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24));
            $total_price = $days * $vehicle['rental_price'];
            
            if (createRental($conn, $_SESSION['user_id'], $vehicle_id, $start_date, $end_date, $total_price)) {
                setFlashMessage('success', 'Rental request submitted successfully!');
                redirect('my-rentals.php');
            } else {
                $errors[] = 'Failed to submit rental request. Please try again.';
            }
        }
        
        if (!empty($errors)) {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    }
    
    if (isset($_POST['purchase_submit'])) {
        requireLogin();
        
        if (createPurchase($conn, $_SESSION['user_id'], $vehicle_id, $vehicle['purchase_price'])) {
            setFlashMessage('success', 'Purchase request submitted successfully!');
            redirect('my-purchases.php');
        } else {
            setFlashMessage('danger', 'Failed to submit purchase request. Please try again.');
        }
    }
    
    if (isset($_POST['review_submit'])) {
        requireLogin();
        
        $rating = (int)$_POST['rating'];
        $comment = sanitizeInput($_POST['comment']);
        
        if ($rating < 1 || $rating > 5) {
            setFlashMessage('danger', 'Please select a valid rating.');
        } else {
            $sql = "INSERT INTO reviews (user_id, vehicle_id, rating, comment) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiis", $_SESSION['user_id'], $vehicle_id, $rating, $comment);
            
            if ($stmt->execute()) {
                setFlashMessage('success', 'Review submitted successfully!');
                redirect('vehicle-details.php?id=' . $vehicle_id);
            } else {
                setFlashMessage('danger', 'Failed to submit review. Please try again.');
            }
        }
    }
}

include 'includes/header.php';

// Get vehicle images
$vehicle_images = getVehicleImages($conn, $vehicle_id);

// Get vehicle reviews
$reviews = getVehicleReviews($conn, $vehicle_id);
?>

<div class="vehicle-details">
    <div class="container">
        <div class="row">
            <!-- Vehicle Images -->
            <div class="col-md-6">
                <div class="vehicle-main-image-container">
                    <img src="<?php echo getVehicleImage($vehicle); ?>" 
                         alt="<?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>" 
                         class="vehicle-main-image">
                </div>
                
                <?php if (count($vehicle_images) > 1): ?>
                    <div class="vehicle-thumbnails">
                        <?php foreach ($vehicle_images as $image): ?>
                            <img src="<?php echo htmlspecialchars($image['image_url']); ?>" 
                                 alt="Vehicle thumbnail"
                                 onclick="changeMainImage(this)">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Vehicle Information -->
            <div class="col-md-6">
                <div class="vehicle-info-section">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h1>
                            <p class="text-muted"><?php echo $vehicle['year']; ?> • <?php echo htmlspecialchars($vehicle['category_name']); ?></p>
                        </div>
                        <div class="vehicle-status <?php echo $vehicle['status']; ?>">
                            <?php echo ucfirst($vehicle['status']); ?>
                        </div>
                    </div>
                    
                    <div class="vehicle-prices mb-4">
                        <div class="row">
                            <div class="col-6">
                                <div class="price-card">
                                    <h4>Rental Price</h4>
                                    <div class="price"><?php echo formatPrice($vehicle['rental_price']); ?></div>
                                    <small class="text-muted">per day</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="price-card">
                                    <h4>Purchase Price</h4>
                                    <div class="price"><?php echo formatPrice($vehicle['purchase_price']); ?></div>
                                    <small class="text-muted">one-time</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="vehicle-description mb-4">
                        <h4>Description</h4>
                        <p><?php echo nl2br(htmlspecialchars($vehicle['description'])); ?></p>
                    </div>
                    
                    <div class="vehicle-specs mb-4">
                        <h4>Specifications</h4>
                        <div class="spec-item">
                            <span class="spec-label">Brand:</span>
                            <span class="spec-value"><?php echo htmlspecialchars($vehicle['brand']); ?></span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Model:</span>
                            <span class="spec-value"><?php echo htmlspecialchars($vehicle['model']); ?></span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Year:</span>
                            <span class="spec-value"><?php echo $vehicle['year']; ?></span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Category:</span>
                            <span class="spec-value"><?php echo htmlspecialchars($vehicle['category_name']); ?></span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Status:</span>
                            <span class="spec-value"><?php echo ucfirst($vehicle['status']); ?></span>
                        </div>
                    </div>
                    
                    <?php if ($vehicle['status'] === 'available'): ?>
                        <div class="action-buttons">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#rentalModal">
                                <i class="fas fa-calendar"></i> Rent Vehicle
                            </button>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#purchaseModal">
                                <i class="fas fa-shopping-cart"></i> Buy Vehicle
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            This vehicle is currently <?php echo $vehicle['status']; ?> and not available for rental or purchase.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Reviews Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="reviews-section">
                    <h3>Customer Reviews</h3>
                    
                    <?php if (isLoggedIn()): ?>
                        <div class="review-form mb-4">
                            <h5>Write a Review</h5>
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Rating</label>
                                            <div class="rating-input">
                                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                                    <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required>
                                                    <label for="star<?php echo $i; ?>" class="star">★</label>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="comment">Comment</label>
                                            <textarea class="form-control" id="comment" name="comment" rows="2" placeholder="Share your experience..."></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" name="review_submit" class="btn btn-primary">Submit Review</button>
                            </form>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (count($reviews) > 0): ?>
                        <div class="reviews-list">
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-card">
                                    <div class="review-header">
                                        <div>
                                            <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                                            <div class="review-rating">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <?php echo $i <= $review['rating'] ? '★' : '☆'; ?>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="review-date"><?php echo formatDate($review['created_at']); ?></div>
                                    </div>
                                    <?php if (!empty($review['comment'])): ?>
                                        <div class="review-comment">
                                            <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No reviews yet. Be the first to review this vehicle!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rental Modal -->
<div class="modal fade" id="rentalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rent <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!isLoggedIn()): ?>
                    <div class="alert alert-info">
                        Please <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">login</a> to rent this vehicle.
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <strong>Rental Rate:</strong> <?php echo formatPrice($vehicle['rental_price']); ?> per day
                        </div>
                        <button type="submit" name="rental_submit" class="btn btn-primary w-100">Submit Rental Request</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Purchase Modal -->
<div class="modal fade" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Purchase <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!isLoggedIn()): ?>
                    <div class="alert alert-info">
                        Please <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">login</a> to purchase this vehicle.
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div class="alert alert-success">
                            <h4>Purchase Details</h4>
                            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></p>
                            <p><strong>Year:</strong> <?php echo $vehicle['year']; ?></p>
                            <p><strong>Purchase Price:</strong> <?php echo formatPrice($vehicle['purchase_price']); ?></p>
                        </div>
                        <p class="text-muted">Submitting this purchase request will initiate the purchase process. Our team will contact you to complete the transaction.</p>
                        <button type="submit" name="purchase_submit" class="btn btn-success w-100">Submit Purchase Request</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function changeMainImage(thumbnail) {
    const mainImage = document.querySelector('.vehicle-main-image');
    const tempSrc = mainImage.src;
    mainImage.src = thumbnail.src;
    thumbnail.src = tempSrc;
}
</script>

<?php include 'includes/footer.php'; ?>
