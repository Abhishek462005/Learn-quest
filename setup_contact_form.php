<?php
require_once 'config/database.php';

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read and execute the SQL file
$sql = file_get_contents('database/contact_form.sql');

if ($sql === false) {
    die("Error: Could not read contact_form.sql file");
}

// Execute SQL queries
if ($conn->multi_query($sql)) {
    echo "Contact form table created successfully!\n";
    
    // Clear any remaining results
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
} else {
    echo "Error creating contact form table: " . $conn->error . "\n";
}

$conn->close();
?>
