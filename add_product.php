<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are filled
    if (!empty($_POST['productName']) && !empty($_POST['productPrice']) && !empty($_POST['productDescription'])) {
        
        // Sanitize inputs
        $productName = htmlspecialchars($_POST['productName']);
        $productPrice = floatval($_POST['productPrice']);
        $productDescription = htmlspecialchars($_POST['productDescription']);

        // File upload handling
        if (isset($_FILES['productImage'])) {
            $uploadDir = 'uploads/'; // Directory where uploaded files will be stored
            $uploadFile = $uploadDir . basename($_FILES['productImage']['name']); // Full path to uploaded file

            // Check if directory exists or create it
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true); // Create directory recursively if it doesn't exist
            }

            // Move uploaded file to the specified directory
            if (move_uploaded_file($_FILES['productImage']['tmp_name'], $uploadFile)) {
                // Connect to your database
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

                // SQL insert query for pending products
                $imagePath = $uploadFile; // Path to uploaded file
                $sql = "INSERT INTO pending (name, price, description, image) VALUES ('$productName', $productPrice, '$productDescription', '$imagePath')";

                if ($conn->query($sql) === TRUE) {
                    echo '<script>alert("Produit ajouté avec succès. En attente d\'approbation."); window.location = "fourdashboard.php";</script>';
                } else {
                    echo '<script>alert("Erreur lors de l\'ajout du produit: ' . $conn->error . '");</script>';
                }
                $conn->close();
            } else {
                echo '<script>alert("Erreur lors de l\'upload de l\'image.");</script>';
            }
        } else {
            echo '<script>alert("Aucun fichier image n\'a été téléchargé.");</script>';
        }

    } else {
        echo "All fields are required.";
    }
} else {
    echo "Form submission method not allowed.";
}
?>
