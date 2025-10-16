<?php
// Ensure the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    // Prepare data for insertion
    $username = $_POST['username'];
    $password = $_POST['password']; // Ensure to hash this password for security

    // SQL to insert data into providers table
    $sql = "INSERT INTO providers (username, password) VALUES ('$username', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Success message
        echo "Nouveau fournisseur ajouté avec succès.";

        // JavaScript alert after PHP message
        echo "<script>alert('Nouveau fournisseur ajouté avec succès.');</script>";

        // Redirect back to dashboard after a short delay (optional)
        echo "<script>setTimeout(function() {
            window.location.href = 'superadmindashboard.php'; // Replace with your actual dashboard page URL
        }, 1);</script>"; // Redirect after 1 second (1000 milliseconds)
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }

    // Close database connection
    $conn->close();
}
?>
