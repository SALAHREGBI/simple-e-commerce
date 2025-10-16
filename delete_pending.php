<?php
// Check if form is submitted and method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pending_id'])) {
    
    // Sanitize and validate input
    $pending_id = intval($_POST['pending_id']);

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

    // SQL delete query
    $sql = "DELETE FROM pending WHERE id = $pending_id";

    if ($conn->query($sql) === TRUE) {
        // Deletion successful
        echo '<script>alert("Produit en attente supprimé avec succès.");</script>';
    } else {
        // Error during deletion
        echo '<script>alert("Erreur lors de la suppression du produit en attente: ' . $conn->error . '");</script>';
    }

    // Close database connection
    $conn->close();

} else {
    // Invalid request method or missing data
    echo '<script>alert("Action non autorisée.");</script>';
}
?>
