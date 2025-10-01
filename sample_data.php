<?php
require_once 'config.php';
include 'includes/functions.php';

echo "<h1>Inserting Sample Data</h1>";

// Sample vehicles data
$sample_vehicles = [
    // Trucks
    [
        'category_id' => 1,
        'brand' => 'Ford',
        'model' => 'F-150',
        'year' => 2023,
        'description' => 'Powerful and reliable pickup truck perfect for heavy-duty work and towing. Features advanced safety technology and comfortable interior.',
        'rental_price' => 89.99,
        'purchase_price' => 45000.00,
        'image_url' => 'https://images.unsplash.com/photo-1604754744193-bf6e19d4a5ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 1,
        'brand' => 'Chevrolet',
        'model' => 'Silverado',
        'year' => 2022,
        'description' => 'Versatile full-size truck with excellent payload capacity and modern features. Ideal for both work and everyday use.',
        'rental_price' => 85.00,
        'purchase_price' => 42000.00,
        'image_url' => 'https://images.unsplash.com/photo-1604754744193-bf6e19d4a5ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 1,
        'brand' => 'Ram',
        'model' => '1500',
        'year' => 2023,
        'description' => 'Premium pickup truck with luxurious interior and impressive towing capabilities. Built for comfort and performance.',
        'rental_price' => 95.00,
        'purchase_price' => 48000.00,
        'image_url' => 'https://images.unsplash.com/photo-1604754744193-bf6e19d4a5ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    
    // Motorcycles
    [
        'category_id' => 2,
        'brand' => 'Harley-Davidson',
        'model' => 'Street Glide',
        'year' => 2023,
        'description' => 'Iconic touring motorcycle with comfortable riding position and powerful engine. Perfect for long-distance journeys.',
        'rental_price' => 65.00,
        'purchase_price' => 28000.00,
        'image_url' => 'https://images.unsplash.com/photo-1558981285-6f0c9496bb0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 2,
        'brand' => 'Honda',
        'model' => 'CBR600RR',
        'year' => 2022,
        'description' => 'High-performance sport bike with excellent handling and speed. Ideal for track days and spirited riding.',
        'rental_price' => 55.00,
        'purchase_price' => 12000.00,
        'image_url' => 'https://images.unsplash.com/photo-1558981285-6f0c9496bb0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 2,
        'brand' => 'Yamaha',
        'model' => 'MT-07',
        'year' => 2023,
        'description' => 'Versatile naked bike with torquey engine and agile handling. Great for both beginners and experienced riders.',
        'rental_price' => 45.00,
        'purchase_price' => 8500.00,
        'image_url' => 'https://images.unsplash.com/photo-1558981285-6f0c9496bb0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    
    // Tractors
    [
        'category_id' => 3,
        'brand' => 'John Deere',
        'model' => '5075E',
        'year' => 2022,
        'description' => 'Reliable utility tractor perfect for farming and agricultural work. Efficient fuel consumption and easy maintenance.',
        'rental_price' => 120.00,
        'purchase_price' => 35000.00,
        'image_url' => 'https://images.unsplash.com/photo-1580115391044-0d6e5d03b406?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 3,
        'brand' => 'Kubota',
        'model' => 'M7060',
        'year' => 2023,
        'description' => 'Heavy-duty tractor with advanced features and comfortable cab. Excellent for large-scale farming operations.',
        'rental_price' => 150.00,
        'purchase_price' => 55000.00,
        'image_url' => 'https://images.unsplash.com/photo-1580115391044-0d6e5d03b406?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 3,
        'brand' => 'New Holland',
        'model' => 'Workmaster 75',
        'year' => 2022,
        'description' => 'Versatile tractor suitable for various agricultural and construction tasks. Durable and easy to operate.',
        'rental_price' => 110.00,
        'purchase_price' => 32000.00,
        'image_url' => 'https://images.unsplash.com/photo-1580115391044-0d6e5d03b406?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    
    // RVs
    [
        'category_id' => 4,
        'brand' => 'Winnebago',
        'model' => 'Adventure',
        'year' => 2023,
        'description' => 'Luxury Class A motorhome with all amenities for comfortable travel. Perfect for family vacations and long trips.',
        'rental_price' => 200.00,
        'purchase_price' => 180000.00,
        'image_url' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 4,
        'brand' => 'Airstream',
        'model' => 'Flying Cloud',
        'year' => 2023,
        'description' => 'Iconic travel trailer with timeless design and modern comforts. Easy to tow and set up at any campsite.',
        'rental_price' => 120.00,
        'purchase_price' => 95000.00,
        'image_url' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 4,
        'brand' => 'Grand Design',
        'model' => 'Reflection',
        'year' => 2022,
        'description' => 'Spacious fifth wheel with residential-style features. Perfect for extended stays and full-time living.',
        'rental_price' => 150.00,
        'purchase_price' => 75000.00,
        'image_url' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    
    // Other Vehicles
    [
        'category_id' => 5,
        'brand' => 'Jeep',
        'model' => 'Wrangler',
        'year' => 2023,
        'description' => 'Iconic off-road vehicle with removable doors and roof. Perfect for adventure seekers and off-road enthusiasts.',
        'rental_price' => 75.00,
        'purchase_price' => 35000.00,
        'image_url' => 'https://images.unsplash.com/photo-1551641153-34907d8405c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    [
        'category_id' => 5,
        'brand' => 'ATV',
        'model' => 'Grizzly 700',
        'year' => 2022,
        'description' => 'Powerful all-terrain vehicle built for tough terrain. Great for hunting, farming, and recreational riding.',
        'rental_price' => 40.00,
        'purchase_price' => 9000.00,
        'image_url' => 'https://images.unsplash.com/photo-1551641153-34907d8405c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ]
];

// Insert sample vehicles
foreach ($sample_vehicles as $vehicle) {
    // Check if vehicle already exists
    $check_sql = "SELECT id FROM vehicles WHERE brand = ? AND model = ? AND year = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ssi", $vehicle['brand'], $vehicle['model'], $vehicle['year']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $insert_sql = "INSERT INTO vehicles (category_id, brand, model, year, description, rental_price, purchase_price, image_url, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available')";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("issisdds", 
            $vehicle['category_id'], 
            $vehicle['brand'], 
            $vehicle['model'], 
            $vehicle['year'], 
            $vehicle['description'], 
            $vehicle['rental_price'], 
            $vehicle['purchase_price'], 
            $vehicle['image_url']
        );
        
        if ($stmt->execute()) {
            echo "Vehicle inserted: {$vehicle['brand']} {$vehicle['model']} ({$vehicle['year']})<br>";
        } else {
            echo "Error inserting vehicle: {$vehicle['brand']} {$vehicle['model']}<br>";
        }
    } else {
        echo "Vehicle already exists: {$vehicle['brand']} {$vehicle['model']} ({$vehicle['year']})<br>";
    }
    $stmt->close();
}

// Sample users
$sample_users = [
    [
        'username' => 'john_doe',
        'email' => 'john@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'full_name' => 'John Doe',
        'phone' => '5551234567',
        'address' => '123 Main St, City, State 12345'
    ],
    [
        'username' => 'jane_smith',
        'email' => 'jane@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'full_name' => 'Jane Smith',
        'phone' => '5559876543',
        'address' => '456 Oak Ave, City, State 12345'
    ],
    [
        'username' => 'bob_wilson',
        'email' => 'bob@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'full_name' => 'Bob Wilson',
        'phone' => '5554567890',
        'address' => '789 Pine Rd, City, State 12345'
    ]
];

// Insert sample users
foreach ($sample_users as $user) {
    // Check if user already exists
    $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ss", $user['username'], $user['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $insert_sql = "INSERT INTO users (username, email, password, full_name, phone, address) 
                        VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ssssss", 
            $user['username'], 
            $user['email'], 
            $user['password'], 
            $user['full_name'], 
            $user['phone'], 
            $user['address']
        );
        
        if ($stmt->execute()) {
            echo "User inserted: {$user['full_name']}<br>";
        } else {
            echo "Error inserting user: {$user['full_name']}<br>";
        }
    } else {
        echo "User already exists: {$user['full_name']}<br>";
    }
    $stmt->close();
}

// Sample reviews
$sample_reviews = [
    [
        'user_id' => 1,
        'vehicle_id' => 1,
        'rating' => 5,
        'comment' => 'Excellent truck! Very comfortable and powerful. Perfect for my needs.'
    ],
    [
        'user_id' => 2,
        'vehicle_id' => 4,
        'rating' => 4,
        'comment' => 'Great motorcycle for long rides. Comfortable and reliable.'
    ],
    [
        'user_id' => 3,
        'vehicle_id' => 7,
        'rating' => 5,
        'comment' => 'This tractor has been a workhorse on our farm. Highly recommended!'
    ],
    [
        'user_id' => 1,
        'vehicle_id' => 10,
        'rating' => 4,
        'comment' => 'Amazing RV for family vacations. Spacious and well-equipped.'
    ],
    [
        'user_id' => 2,
        'vehicle_id' => 13,
        'rating' => 5,
        'comment' => 'Perfect off-road vehicle. Handles rough terrain like a dream!'
    ]
];

// Insert sample reviews
foreach ($sample_reviews as $review) {
    // Check if review already exists
    $check_sql = "SELECT id FROM reviews WHERE user_id = ? AND vehicle_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $review['user_id'], $review['vehicle_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $insert_sql = "INSERT INTO reviews (user_id, vehicle_id, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("iiis", 
            $review['user_id'], 
            $review['vehicle_id'], 
            $review['rating'], 
            $review['comment']
        );
        
        if ($stmt->execute()) {
            echo "Review inserted for vehicle ID: {$review['vehicle_id']}<br>";
        } else {
            echo "Error inserting review for vehicle ID: {$review['vehicle_id']}<br>";
        }
    } else {
        echo "Review already exists for vehicle ID: {$review['vehicle_id']}<br>";
    }
    $stmt->close();
}

$conn->close();
echo "<h3>Sample data insertion completed!</h3>";
echo "<p><strong>Admin Login:</strong> admin / admin123</p>";
echo "<p><strong>Sample Users:</strong></p>";
echo "<ul>";
foreach ($sample_users as $user) {
    echo "<li>{$user['username']} / password123</li>";
}
echo "</ul>";
echo "<p><a href='index.php'>Go to Homepage</a></p>";
?>
