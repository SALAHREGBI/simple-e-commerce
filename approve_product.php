<?php
// Database connection configuration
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

// Check if pending_id is received via POST
if(isset($_POST['pending_id'])) {
    $pending_id = $_POST['pending_id'];

    // Fetch pending product details
    $sql_select = "SELECT name, price, description, image FROM pending WHERE id = $pending_id";
    $result_select = $conn->query($sql_select);

    if ($result_select->num_rows > 0) {
        // Fetch product details
        $row = $result_select->fetch_assoc();
        $name = $row['name'];
        $price = $row['price'];
        $description = $row['description'];
        $image = $row['image'];

        // Insert into products table
        $sql_insert = "INSERT INTO products (name, price, description, image) VALUES ('$name', '$price', '$description', '$image')";

        if ($conn->query($sql_insert) === TRUE) {
            // Delete from pending table after successful insert
            $sql_delete = "DELETE FROM pending WHERE id = $pending_id";

            if ($conn->query($sql_delete) === TRUE) {
                // Set session variable for success message
                session_start();
                $_SESSION['approval_message'] = "Requête approuvée";
            } else {
                echo "Error deleting record from pending: " . $conn->error;
            }
        } else {
            echo "Error inserting record into products: " . $conn->error;
        }
    } else {
        echo "No product found in pending with ID: $pending_id";
    }
} else {
    echo "No product ID received.";
}

// Close database connection
$conn->close();

// Redirect back to the dashboard after processing
header("Location: superadmindashboard.php");
exit();
?>
