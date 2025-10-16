<?php
session_start();

// Database connection parameters
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "providers_db";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);

    // Execute statement
    $stmt->execute();

    // Store the result
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Bind result variables
        $stmt->bind_result($stored_password);
        $stmt->fetch();

        // Debugging: Check retrieved password
        error_log("Retrieved password: " . $stored_password);

        // Verify the password (plain text comparison)
        if ($password === $stored_password) {
            // Debugging: Password verification success
            error_log("Password verification successful");

            // Successful login
            header("Location: userdashboard.php"); // Redirect to the dashboard
            exit();
        } else {
            // Debugging: Password verification failed
            error_log("Password verification failed");

            // Incorrect password
            $_SESSION['error'] = "Nom d'utilisateur ou mot de passe incorrect";
            header("Location: userloginform.php"); // Redirect back to the login form
            exit();
        }
    } else {
        // Debugging: Username not found
        error_log("Username not found");

        // Username not found
        $_SESSION['error'] = "Nom d'utilisateur ou mot de passe incorrect";
        header("Location: userloginform.php"); // Redirect back to the login form
        exit();
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
