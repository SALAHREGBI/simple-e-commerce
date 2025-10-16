<?php
// Database configuration
$servername = "localhost"; // Change this if necessary
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "providers_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$card_number = $_POST['card-number'];
$card_name = $_POST['card-name'];
$expiry_date = $_POST['expiry-date'];
$cvv = $_POST['cvv'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO payments (card_number, card_name, expiry_date, cvv) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $card_number, $card_name, $expiry_date, $cvv);

// Execute the statement
if ($stmt->execute()) {
    echo "Payment successful! Thank you.";
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
?>
