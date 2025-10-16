<?php
// Database connection details
$servername = "localhost";
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "providers_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO contacts (firstName, lastName, email, phoneNumber, adresse, date, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $firstName, $lastName, $email, $phoneNumber, $adresse, $date, $message);

// Set parameters and execute
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$phoneNumber = $_POST['phoneNumber'];
$adresse = $_POST['adresse'];
$date = $_POST['date'];
$message = $_POST['message'];

if ($stmt->execute()) {
    echo "<script>
            alert('Votre message a été envoyé avec succès!');
            window.location.href = 'index.php'; // Replace with the URL you want to redirect to
          </script>";
} else {
    echo "<script>
            alert('Erreur lors de l\'envoi du message. Veuillez réessayer.');
            window.history.back(); // This will return to the previous page
          </script>";
}

$stmt->close();
$conn->close();
?>
