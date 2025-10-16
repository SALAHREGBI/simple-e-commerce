<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Signup</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');
        body {
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    background-color: #f9f9f9;
    color: #333;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.signup-container {
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    width: 400px;
    text-align: center;
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

h2 {
    margin-bottom: 20px;
    color: #2c4c74;
}

form {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

.form-group {
    margin-bottom: 20px;
    text-align: left;
    width: 80%;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #555;
}

input[type="text"],
input[type="password"] {
    width: calc(100% - 20px);
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

button {
    padding: 12px 24px;
    background-color: #2c4c74;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
    font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

button:hover {
    background-color: #1d3557;
}

a {
    color: #d0a52e;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
<div class="signup-container">
        <h2>Provider Signup</h2>
        <form id="provider-signup-form" action="provider-signupprocess.php" method="post">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Signup</button>
        </form>
        <p>Already have an account? <a href="Fournisseurslogin.php">Login</a></p>
    </div>
</body>
</html>
