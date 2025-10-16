<?php
session_start(); // Start session if not already started

// Database connection details
$servername = "localhost";
$username = "your_mysql_username";
$password = "your_mysql_password";
$dbname = "your_database_name";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adminName = $_POST['admin-name'];
    $adminPassword = $_POST['admin-password'];

    // Escape inputs to prevent SQL injection
    $adminName = $conn->real_escape_string($adminName);
    $adminPassword = $conn->real_escape_string($adminPassword);

    // SQL query to fetch admin credentials
    $sql = "SELECT * FROM admins WHERE admin_name='$adminName' AND admin_password='$adminPassword'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Admin credentials are correct, set session variables or tokens
        $_SESSION['admin_loggedin'] = true;
        $_SESSION['admin_name'] = $adminName;

        // Redirect to dashboard or any secure page
        header("Location: dashboard.php");
        exit;
    } else {
        // Invalid credentials, redirect back to login with error message
        header("Location: index.php?error=invalid_credentials");
        exit;
    }
}

// Close the database connection
$conn->close();
?>

$conn->close();
?>
