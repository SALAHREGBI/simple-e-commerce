<?php
// fetch_products.php

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "providers_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch products
$sql = "SELECT id, name, price, description, image FROM products";
$result = $conn->query($sql);

// Prepare an array to hold the products
$products = array();

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    echo "0 results";
}

$conn->close();

// Return JSON response
header('Content-Type: application/json');
echo json_encode($products);
?>
