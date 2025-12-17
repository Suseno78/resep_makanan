<?php
// Import database schema
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read SQL file
$sql = file_get_contents('database_schema.sql');

// Execute multi query
if ($conn->multi_query($sql)) {
    echo "Database created successfully!<br>";
    
    // Process all results
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
    
    echo "All tables and data imported successfully!<br>";
    echo "<a href='index.php'>Go to Homepage</a>";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>
