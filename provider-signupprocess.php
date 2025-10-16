<?php
// Ensure these credentials match your MySQL database setup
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

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; // Without hashing

    // Prepare SQL statement (without hashing)
    $sql = "INSERT INTO providers (username, password) VALUES ('$username', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Display success message using JavaScript alert
        echo '<script>alert("New record created successfully");</script>';
        // Redirect to login page or any other page after successful signup
       header("Location: Fournisseurslogin.php");
        // exit();
    } else {
        // Display error message with SQL query and error details
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
