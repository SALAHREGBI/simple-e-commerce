<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');

body {
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    background-color: #f4f4f4;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.signup-form {
    background-color: #fff;
    padding: 30px;
    width: 400px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.signup-form h2 {
    font-size: 24px;
    margin-bottom: 20px;
    text-align: center;
    color: #333;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: bold;
    display: block;
    margin-bottom: 8px;
    color: #555;
}

.input-field {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.signup-button {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background-color: #2c4c74;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

.signup-button:hover {
    background-color: #204061;
}

#backbtn {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background-color: red;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

.form-footer {
    margin-top: 20px;
    text-align: center;
}

.form-footer a {
    color: #2c4c74;
    text-decoration: none;
}

.form-footer a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
<form id="provider-signup-form" class="signup-form" method="post" action="signup.php" style="
    padding: 87px;
">
    <h2>S'inscrire</h2>
    <div class="form-group">
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" id="username" name="username" class="input-field" required>
    </div>
    <div class="form-group">
        <label for="email">Adresse email :</label>
        <input type="email" id="email" name="email" class="input-field" required>
    </div>
    <div class="form-group">
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" class="input-field" required>
    </div>
    <button type="submit" class="signup-button">S'inscrire</button>
    <div class="form-footer">
        <span>Déjà inscrit ? <a href="userloginform.php">Se connecter ici</a></span>
    </div>
    <br>
    <div class="form-footer">
        <span>se connecter en tant que fournisseur &nbsp<a href="providersignup.php">Se connecter ici</a></span>
    </div>
    <button type="button" class="btn-close" id="backbtn">retour à la page d'accueil</button>
</form>



<script>
    // script.js

document.addEventListener('DOMContentLoaded', function() {
    var backButton = document.getElementById('backbtn');
    
    if (backButton) {
        backButton.addEventListener('click', function() {
            window.location.href = 'index.php'; 
        });
    }
});

</script>
</body>
</html>