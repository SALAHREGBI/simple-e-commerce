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

// Check if provider_id is set and is a valid integer
if (isset($_POST['provider_id']) && is_numeric($_POST['provider_id'])) {
    $provider_id = $_POST['provider_id'];

    // Prepare SQL statement to delete provider
    $sql = "DELETE FROM providers WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        echo "Erreur de préparation de la requête : " . $conn->error;
    } else {
        // Bind parameters
        $stmt->bind_param("i", $provider_id);

        // Execute statement
        if ($stmt->execute()) {
            echo "Fournisseur supprimé avec succès.";
        } else {
            echo "Erreur lors de la suppression du fournisseur : " . $conn->error;
        }
    }

    // Close statement
    $stmt->close();
} else {
    echo "ID du fournisseur invalide.";
}

// Close database connection
$conn->close();
?>
