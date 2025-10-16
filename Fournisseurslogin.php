<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Provider Login</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    background-color: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 300px;
}

form {
    display: flex;
    flex-direction: column;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

.form-group {
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    color: #333;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 3px;
}

button {
    padding: 10px 15px;
    border: none;
    cursor: pointer;
    border-radius: 3px;
}

.btn-login {
    background-color: #2c4c74;
    color: #fff;
    margin-right: 10px;
}

.btn-close {
    background-color: #ddd;
    color: #333;
}

.btn-login:hover,
.btn-close:hover {
    opacity: 0.8;
}

</style>
</head>
<body>
<div class="login-container">
    <form id="provider-login-form" action="fourslogin.php" method="POST">
        <h2>fournisseur</h2>
        <div class="form-group">
            <label for="username">nom d'utilisateur</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de pass</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn-login">se connecter</button>
            <button type="button" class="btn-close" id="backbtn">Retour</button>
        </div>
    </form>
</div>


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



