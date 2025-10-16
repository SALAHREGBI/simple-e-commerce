<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: "Titillium Web", sans-serif;
            font-weight: 600;
            font-style: normal;
            margin: 0;
        }
        .container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }
        .input-field {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .login-button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #2c4c74;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            font-family: "Titillium Web", sans-serif;
            font-weight: 600;
            font-style: normal;
            cursor: pointer;
        }
        .login-button:hover {
            background-color: #1d3557;
        }
        .form-footer {
            margin-top: 15px;
            text-align: center;
            color: #666;
        }
        .form-footer a {
            color: #2c4c74;
            text-decoration: none;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container" style="padding: 79px;">
    <form id="user-login-form" class="login-form" method="post" action="userlg.php">
        <h2> connexion d'utilisateur</h2>
        <?php
        session_start();
        if (isset($_SESSION['error'])) {
            echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>
        <div class="form-group">
            <label for="username">nom d'utilisateur:</label>
            <input type="text" id="username" name="username" class="input-field" required>
        </div>
        <div class="form-group">
            <label for="password">mot de pass:</label>
            <input type="password" id="password" name="password" class="input-field" required>
        </div>
        <button type="submit" class="login-button">Login</button>
        <div class="form-footer">
            <span>Vous n'avez pas de compte ? <a href="signupform.php">Inscrivez-vous ici</a></span>
        </div>
    </form>
</div>
</body>
</html>
