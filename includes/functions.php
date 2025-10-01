<?php
// Database functions
function getFeaturedVehicles($conn, $limit = 6) {
    $sql = "SELECT v.*, c.name as category_name 
            FROM vehicles v 
            JOIN categories c ON v.category_id = c.id 
            WHERE v.status = 'available' 
            ORDER BY v.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getVehiclesByCategory($conn, $category_id, $limit = 12) {
    $sql = "SELECT v.*, c.name as category_name 
            FROM vehicles v 
            JOIN categories c ON v.category_id = c.id 
            WHERE v.category_id = ? AND v.status = 'available' 
            ORDER BY v.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $category_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getVehicleById($conn, $vehicle_id) {
    $sql = "SELECT v.*, c.name as category_name 
            FROM vehicles v 
            JOIN categories c ON v.category_id = c.id 
            WHERE v.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function searchVehicles($conn, $query, $category_id = null) {
    $sql = "SELECT v.*, c.name as category_name 
            FROM vehicles v 
            JOIN categories c ON v.category_id = c.id 
            WHERE v.status = 'available' 
            AND (v.brand LIKE ? OR v.model LIKE ? OR v.description LIKE ?)";
    
    if ($category_id) {
        $sql .= " AND v.category_id = ?";
    }
    
    $sql .= " ORDER BY v.created_at DESC";
    
    $search_term = "%$query%";
    $stmt = $conn->prepare($sql);
    
    if ($category_id) {
        $stmt->bind_param("sssi", $search_term, $search_term, $search_term, $category_id);
    } else {
        $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getVehicleImages($conn, $vehicle_id) {
    $sql = "SELECT * FROM vehicle_images WHERE vehicle_id = ? ORDER BY is_primary DESC, created_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getVehicleReviews($conn, $vehicle_id) {
    $sql = "SELECT r.*, u.full_name, u.username 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.vehicle_id = ? 
            ORDER BY r.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Helper functions
function getCategoryIcon($category_name) {
    $icons = [
        'Trucks' => 'truck',
        'Motorcycles' => 'motorcycle',
        'Tractors' => 'tractor',
        'RVs' => 'rv',
        'Other Vehicles' => 'car'
    ];
    return $icons[$category_name] ?? 'car';
}

function getVehicleImage($vehicle) {
    if (!empty($vehicle['image_url'])) {
        return htmlspecialchars($vehicle['image_url']);
    }
    return 'assets/images/placeholder-vehicle.jpg';
}

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// User authentication functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit();
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: index.php');
        exit();
    }
}

// Input validation and sanitization
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9]{10,15}$/', $phone);
}

// URL and redirect functions
function redirect($url) {
    header("Location: $url");
    exit();
}

function getCurrentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

// Flash message functions
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

// Rental and purchase functions
function createRental($conn, $user_id, $vehicle_id, $start_date, $end_date, $total_price) {
    $sql = "INSERT INTO rentals (user_id, vehicle_id, start_date, end_date, total_price) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissd", $user_id, $vehicle_id, $start_date, $end_date, $total_price);
    return $stmt->execute();
}

function createPurchase($conn, $user_id, $vehicle_id, $total_price) {
    $sql = "INSERT INTO purchases (user_id, vehicle_id, total_price) 
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iid", $user_id, $vehicle_id, $total_price);
    return $stmt->execute();
}

function getUserRentals($conn, $user_id) {
    $sql = "SELECT r.*, v.brand, v.model, v.image_url 
            FROM rentals r 
            JOIN vehicles v ON r.vehicle_id = v.id 
            WHERE r.user_id = ? 
            ORDER BY r.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getUserPurchases($conn, $user_id) {
    $sql = "SELECT p.*, v.brand, v.model, v.image_url 
            FROM purchases p 
            JOIN vehicles v ON p.vehicle_id = v.id 
            WHERE p.user_id = ? 
            ORDER BY p.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Admin functions
function getAllVehicles($conn, $limit = 50) {
    $sql = "SELECT v.*, c.name as category_name 
            FROM vehicles v 
            JOIN categories c ON v.category_id = c.id 
            ORDER BY v.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllUsers($conn, $limit = 50) {
    $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllRentals($conn, $limit = 50) {
    $sql = "SELECT r.*, u.full_name as user_name, v.brand, v.model 
            FROM rentals r 
            JOIN users u ON r.user_id = u.id 
            JOIN vehicles v ON r.vehicle_id = v.id 
            ORDER BY r.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllPurchases($conn, $limit = 50) {
    $sql = "SELECT p.*, u.full_name as user_name, v.brand, v.model 
            FROM purchases p 
            JOIN users u ON p.user_id = u.id 
            JOIN vehicles v ON p.vehicle_id = v.id 
            ORDER BY p.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Additional admin functions
function getCategoryById($conn, $category_id) {
    $sql = "SELECT * FROM categories WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getVehicleCountByCategory($conn, $category_id) {
    $sql = "SELECT COUNT(*) as count FROM vehicles WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc()['count'];
}

function getAllReviews($conn, $limit = 50) {
    $sql = "SELECT r.*, u.full_name, u.email, v.brand, v.model, v.year 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            JOIN vehicles v ON r.vehicle_id = v.id 
            ORDER BY r.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getStatusBadgeClass($status) {
    switch ($status) {
        case 'available':
        case 'completed':
        case 'approved':
        case 'active':
            return 'success';
        case 'rented':
        case 'pending':
        case 'warning':
            return 'warning';
        case 'sold':
        case 'cancelled':
        case 'rejected':
        case 'danger':
            return 'danger';
        case 'maintenance':
        case 'info':
            return 'info';
        default:
            return 'secondary';
    }
}
?>
