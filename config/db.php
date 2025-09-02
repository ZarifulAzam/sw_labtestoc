<?php
$host = 'localhost';
$port = '1521';
$service_name = 'XE'; // Oracle XE service name
$username = 'your_username'; // Change to your Oracle username
$password = 'your_password'; // Change to your Oracle password

// Oracle connection string
$connection_string = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=$host)(PORT=$port))(CONNECT_DATA=(SERVICE_NAME=$service_name)))";

try {
    // Connect using oci_connect
    $conn = oci_connect($username, $password, $connection_string);
    
    if (!$conn) {
        $error = oci_error();
        die("Connection failed: " . $error['message']);
    }
    
    // Uncomment for testing
    // echo "Connected to Oracle successfully<br>";
    
} catch (Exception $e) {
    die('Connection failed: ' . $e->getMessage());
}

function pr($data = array()) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}
?>