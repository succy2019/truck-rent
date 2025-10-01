<?php
require_once 'config.php';

// Create tables
$queries = [
    // Users table
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        user_type ENUM('customer', 'admin') DEFAULT 'customer',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    // Vehicle categories table
    "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    // Vehicles table
    "CREATE TABLE IF NOT EXISTS vehicles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        brand VARCHAR(50) NOT NULL,
        model VARCHAR(50) NOT NULL,
        year INT NOT NULL,
        description TEXT,
        rental_price DECIMAL(10,2) NOT NULL,
        purchase_price DECIMAL(10,2) NOT NULL,
        status ENUM('available', 'rented', 'sold', 'maintenance') DEFAULT 'available',
        image_url TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )",
    
    // Vehicle images table (for multiple images)
    "CREATE TABLE IF NOT EXISTS vehicle_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        vehicle_id INT NOT NULL,
        image_url VARCHAR(255) NOT NULL,
        is_primary BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
    )",
    
    // Rentals table
    "CREATE TABLE IF NOT EXISTS rentals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        vehicle_id INT NOT NULL,
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'confirmed', 'active', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
    )",
    
    // Purchases table
    "CREATE TABLE IF NOT EXISTS purchases (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        vehicle_id INT NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
    )",
    
    // Reviews table
    "CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        vehicle_id INT NOT NULL,
        rating INT CHECK (rating >= 1 AND rating <= 5),
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
    )",
    
    // User tokens table for "remember me" functionality
    "CREATE TABLE IF NOT EXISTS user_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(255) NOT NULL,
        expiry TIMESTAMP NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY (token)
    )"
];

// Execute queries
foreach ($queries as $query) {
    if ($conn->query($query) === TRUE) {
        echo "Table created successfully or already exists.<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
}

// Insert default categories
$categories = [
    ['Trucks', 'Heavy-duty trucks for various purposes'],
    ['Motorcycles', 'Two-wheeled vehicles for personal transport'],
    ['Tractors', 'Agricultural and construction vehicles'],
    ['RVs', 'Recreational vehicles for camping and travel'],
    ['Other Vehicles', 'Miscellaneous vehicle types']
];

foreach ($categories as $category) {
    $check_sql = "SELECT id FROM categories WHERE name = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $category[0]);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $insert_sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ss", $category[0], $category[1]);
        $stmt->execute();
        echo "Category '{$category[0]}' inserted successfully.<br>";
    }
    $stmt->close();
}

// Insert default admin user
$admin_username = 'admin';
$admin_email = 'admin@truckrental.com';
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$admin_full_name = 'System Administrator';

$check_admin = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($check_admin);
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $insert_admin = "INSERT INTO users (username, email, password, full_name, user_type) VALUES (?, ?, ?, ?, 'admin')";
    $stmt = $conn->prepare($insert_admin);
    $stmt->bind_param("ssss", $admin_username, $admin_email, $admin_password, $admin_full_name);
    $stmt->execute();
    echo "Admin user created successfully. Username: admin, Password: admin123<br>";
}
$stmt->close();

$conn->close();
echo "<br>Database setup completed!";
?>
