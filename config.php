<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'dental_system');  

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$conn->set_charset("utf8mb4");


checkAndCreateTables($conn);


function checkAndCreateTables($conn) {

    $check_users = "SHOW TABLES LIKE 'users'";
    $result = $conn->query($check_users);
    
    if ($result->num_rows == 0) {
        $users_table = "CREATE TABLE users (
            user_id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100),
            phone VARCHAR(20),
            date_of_birth DATE,
            address TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->query($users_table);
    }
    

    $check_services = "SHOW TABLES LIKE 'dental_services'";
    $result = $conn->query($check_services);
    
    if ($result->num_rows == 0) {
        $services_table = "CREATE TABLE dental_services (
            service_id INT PRIMARY KEY AUTO_INCREMENT,
            service_name VARCHAR(100) NOT NULL,
            description TEXT,
            duration_minutes INT DEFAULT 60,
            price DECIMAL(10,2),
            category VARCHAR(50)
        )";
        $conn->query($services_table);
        
        insertDefaultServices($conn);
    }
    

    $check_appointments = "SHOW TABLES LIKE 'appointments'";
    $result = $conn->query($check_appointments);
    
    if ($result->num_rows == 0) {
        $appointments_table = "CREATE TABLE appointments (
            appointment_id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT,
            service_id INT,
            appointment_date DATE NOT NULL,
            appointment_time TIME NOT NULL,
            dentist_preference VARCHAR(100),
            symptoms TEXT,
            status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
            notes TEXT,
            total_price DECIMAL(10,2),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id),
            FOREIGN KEY (service_id) REFERENCES dental_services(service_id)
        )";
        $conn->query($appointments_table);
    }
}


function insertDefaultServices($conn) {
    $services = [
        "('Comprehensive Dental Checkup', 'Complete oral examination including X-rays and oral cancer screening', 45, 120.00, 'Checkup')",
        "('Professional Teeth Cleaning', 'Dental cleaning to remove plaque and tartar buildup', 60, 80.00, 'Cleaning')",
        "('Tooth Colored Filling', 'Composite resin filling for cavities', 60, 150.00, 'Restorative')",
        "('Professional Teeth Whitening', 'In-office teeth whitening treatment', 90, 300.00, 'Cosmetic')",
        "('Wisdom Tooth Extraction', 'Surgical removal of wisdom teeth', 120, 400.00, 'Surgery')",
        "('Dental Braces Consultation', 'Orthodontic consultation and treatment planning', 60, 50.00, 'Orthodontics')",
        "('Root Canal Treatment', 'Endodontic treatment to save infected tooth', 120, 600.00, 'Endodontics')",
        "('Dental Crown Placement', 'Custom crown fabrication and placement', 90, 800.00, 'Restorative')",
        "('Emergency Dental Care', 'Immediate treatment for dental emergencies', 60, 200.00, 'Emergency')",
        "('Dental Implant Consultation', 'Consultation for dental implant placement', 60, 100.00, 'Implants')"
    ];
    
    foreach ($services as $service) {
        $sql = "INSERT INTO dental_services (service_name, description, duration_minutes, price, category) VALUES $service";
        $conn->query($sql);
    }
}
?>