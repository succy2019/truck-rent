<?php
require_once 'config.php';
include 'includes/functions.php';
include 'includes/header.php';

requireLogin();

$page_title = 'My Rentals';

// Get user's rentals
$rentals = getUserRentals($conn, $_SESSION['user_id']);

// Get rental statistics for the user
$stats = [
    'total' => count($rentals),
    'active' => 0,
    'completed' => 0,
    'pending' => 0,
    'cancelled' => 0
];

foreach ($rentals as $rental) {
    switch ($rental['status']) {
        case 'active':
            $stats['active']++;
            break;
        case 'completed':
            $stats['completed']++;
            break;
        case 'pending':
            $stats['pending']++;
            break;
        case 'cancelled':
            $stats['cancelled']++;
            break;
    }
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">My Rentals</h1>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-2 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $stats['total']; ?></h5>
                            <p class="card-text">Total</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $stats['pending']; ?></h5>
                            <p class="card-text">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $stats['active']; ?></h5>
                            <p class="card-text">Active</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $stats['completed']; ?></h5>
                            <p class="card-text">Completed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $stats['cancelled']; ?></h5>
                            <p class="card-text">Cancelled</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="vehicles.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus"></i> Rent More
                                </a>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (count($rentals) > 0): ?>
                <!-- Rentals Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Vehicle</th>
                                        <th>Dates</th>
                                        <th>Total Price</th>
                                        <th>Status</th>
                                        <th>Booked On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rentals as $rental): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($rental['image_url'])): ?>
                                                        <img src="<?php echo htmlspecialchars($rental['image_url']); ?>" 
                                                             alt="<?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?>" 
                                                             class="img-thumbnail me-3" 
                                                             style="width: 60px; height: 60px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="img-thumbnail me-3 d-flex align-items-center justify-content-center bg-secondary" 
                                                             style="width: 60px; height: 60px;">
                                                            <i class="fas fa-car text-white"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <small class="text-muted">Start:</small><br>
                                                    <strong><?php echo formatDate($rental['start_date']); ?></strong>
                                                </div>
                                                <div class="mt-1">
                                                    <small class="text-muted">End:</small><br>
                                                    <strong><?php echo formatDate($rental['end_date']); ?></strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-primary"><?php echo formatPrice($rental['total_price']); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo getStatusBadgeClass($rental['status']); ?>">
                                                    <?php echo ucfirst($rental['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?php echo formatDate($rental['created_at']); ?></small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="vehicle-details.php?id=<?php echo $rental['vehicle_id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="View Vehicle">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if ($rental['status'] === 'active' || $rental['status'] === 'pending'): ?>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                title="Cancel Rental"
                                                                onclick="confirmCancel(<?php echo $rental['id']; ?>)">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- No Rentals Message -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-car fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No Rentals Yet</h4>
                        <p class="text-muted">You haven't rented any vehicles yet. Browse our available vehicles and make your first rental!</p>
                        <a href="vehicles.php" class="btn btn-primary">
                            <i class="fas fa-search"></i> Browse Vehicles
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Cancel Rental Confirmation Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Rental</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this rental? This action cannot be undone.</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Cancellation policies may apply. Please review our terms and conditions.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Rental</button>
                <form method="POST" id="cancelForm" style="display: inline;">
                    <input type="hidden" name="rental_id" id="cancelRentalId">
                    <input type="hidden" name="cancel_rental" value="1">
                    <button type="submit" class="btn btn-danger">Cancel Rental</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmCancel(rentalId) {
    document.getElementById('cancelRentalId').value = rentalId;
    var modal = new bootstrap.Modal(document.getElementById('cancelModal'));
    modal.show();
}

// Handle rental cancellation
document.getElementById('cancelForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        location.reload();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while cancelling the rental. Please try again.');
    });
});
</script>

<?php include 'includes/footer.php'; ?>
