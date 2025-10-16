<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Super Admin</title>
   <style>
    body {
    font-family: 'Titillium Web', 'Poppins', sans-serif;
    background-color: #f9f9f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.login-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 320px;
    padding: 70px;
}

.login-form {
    display: flex;
    flex-direction: column;
   
}

.login-form h2 {
    text-align: center;
    color: #2c4c74;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-weight: bold;
    color: #333;
}

.form-group input[type="text"],
.form-group input[type="password"] {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 100%;
    font-size: 16px;
}

.btn {
    background-color: #d0a52e;
    color: #fff;
    border: none;
    padding: 12px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #b58823;
}

   </style>
</head>
<body>
<div class="login-container">
        <form id="super-admin-login-form" class="login-form" action="adminloginprocess.php" method="POST">
            <h2>Connexion Super Admin</h2>
            <div class="form-group">
                <label for="admin-name">Nom d'administrateur:</label>
                <input type="text" id="admin-name" name="admin-name" required>
            </div>
            <div class="form-group">
                <label for="admin-password">Mot de passe:</label>
                <input type="password" id="admin-password" name="admin-password" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn">Se connecter</button>
            </div>
        </form>
    </div>

    <script>
        // JavaScript code for form validation and redirection
        const form = document.getElementById('super-admin-login-form');

        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting

            // Fetch input values
            const adminName = document.getElementById('admin-name').value;
            const adminPassword = document.getElementById('admin-password').value;

            // Simulate a simple check (replace with actual backend validation)
            if (adminName === 'admin' && adminPassword === 'admin') {
                // Redirect to dashboard page on successful login
                window.location.href = 'superadmindashboard.php';
            } else {
                // Show an error message (you can customize this)
                alert('Identifiant ou mot de passe incorrect.');
            }
        });
    </script>
</body>
</html>
