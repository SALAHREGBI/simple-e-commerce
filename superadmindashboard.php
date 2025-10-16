<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Super Admin</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Titillium+Web:wght@300;400;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', 'Titillium Web', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background-color: #2c4c74;
            color: #fff;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-family: 'Shadows Into Light', cursive;
        }

        nav ul {
            list-style-type: none;
            display: flex;
            justify-content: center;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #d0a52e;
        }

        main {
            margin-top: 20px;
        }

        .dashboard-section {
            background-color: #fff;
            padding: 30px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .dashboard-section h2 {
            color: #2c4c74;
            font-size: 26px;
            margin-bottom: 20px;
            border-bottom: 2px solid #d0a52e;
            padding-bottom: 10px;
        }

        .overview-cards {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
            width: calc(33.333% - 20px);
            padding: 35px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .card h3 {
            color: #2c4c74;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .product-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            flex: 1 0 calc(33.333% - 20px);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .product-card img {
            max-width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .product-card h3 {
            color: #2c4c74;
            font-size: 1.4em;
            margin-bottom: 10px;
        }

        .product-card p {
            font-size: 1em;
            margin-bottom: 10px;
        }

        .product-card form {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-card form button {
            background-color: #2c4c74;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .product-card form button:hover {
            background-color: #e45f22;
        }

        footer {
            background-color: #2c4c74;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
        }

        .delebtn {
    background-color: red;
    padding: 8px 12px; /* Adjust padding to make the button smaller */
    font-size: 14px; /* Adjust font size as needed */
    margin-left: 10px; /* Adjust margin to create space between buttons */
}

        #aprbtn {
        background-color: #2cd648;;
        }

       #delebtn{
        background-color: red;
       }
      


    /* New styles for "Ajouter un Nouveau Fournisseur" section */
    .form-container {
        background-color: #fff;
        padding: 30px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .form-container h3 {
        color: #2c4c74;
        font-size: 26px;
        margin-bottom: 20px;
        border-bottom: 2px solid #d0a52e;
        padding-bottom: 10px;
    }

    .form-container form {
        display: flex;
        flex-direction: column;
        max-width: 400px;
        margin: 0 auto;
    }

    .form-container label {
        font-size: 18px;
        margin-bottom: 10px;
        color: #2c4c74;
    }

    .form-container input[type="text"],
    .form-container input[type="password"] {
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    .form-container button[type="submit"] {
        background-color: #2c4c74;
        color: #fff;
        border: none;
        padding: 12px 20px;
        cursor: pointer;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        font-size: 18px;
    }

    .form-container button[type="submit"]:hover {
        background-color: #e45f22;
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
        }
    }



        .btnflex {
            display: flex;
        }
        @media (max-width: 768px) {
            .card, .product-card {
                width: calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .card, .product-card {
                width: 100%;
            }

            nav ul {
                flex-direction: column;
                align-items: center;
            }

            nav ul li {
                margin: 10px 0;
            }
        }
        #delebtn {
        background-color: red;
        padding: 8px 12px; /* Adjust padding to make the button smaller */
        font-size: 14px; /* Adjust font size as needed */
    }

    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Tableau de Bord - Super Admin</h1>
            <nav>
                <ul>
                    <form action="adminlogout.php" method="get">
                   <button style="background-color: red; border-radius: 10px; font-size :15px; color: white; padding: 10px; border:none; cursor: pointer;">Déconnexion</button>
                    </form>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <section class="dashboard-section">
            <h2>Vue d'ensemble</h2>
            <div class="overview-cards">
                <div class="card">
                    <h3>Demandes à Approuver</h3>
                    <!-- PHP code to fetch pending requests -->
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

                    // Fetch pending products from database
                    $sql = "SELECT id, name, price, description, image FROM pending";
                    $result = $conn->query($sql);

                    // Check if query was successful and result set is valid
                    if ($result === false) {
                        echo "Erreur de requête SQL : " . $conn->error;
                    } else {
                        // Display pending products dynamically
                        if ($result->num_rows > 0) {
                            echo '<div class="product-cards">';
                            while ($row = $result->fetch_assoc()) {
                                ?>
                                <div class="product-card">
                                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                                    <h3><?php echo $row['name']; ?></h3>
                                    <p><?php echo $row['description']; ?></p>
                                    <p>Prix: <?php echo $row['price']; ?> DH</p>
                                    <div class="btnflex">
                                    <form action="approve_product.php" method="POST">
                                        <input type="hidden" name="pending_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" id="aprbtn">Approuver</button>
                                    </form>
                                    <form action="delete_pending.php" method="POST">
                                        <input type="hidden" name="pending_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit"  id="delebtn" style ="margin-left : 4px">Supprimer</button>
                                    </form>
                                    </div>
                                </div>
                                <?php
                            }
                            echo '</div>';
                        } else {
                            echo "<p>Aucune demande en attente trouvée.</p>";
                        }
                    }

                    // Close database connection
                    $conn->close();
                    ?>
                </div>
                <div class="card">
                    <h3>Fournisseurs</h3>
                    <!-- PHP code to fetch providers -->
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

                    // Fetch providers from database
                    $sql = "SELECT username FROM providers";
                    $result = $conn->query($sql);

                    // Check if query was successful and result set is valid
                    if ($result === false) {
                        echo "Erreur de requête SQL : " . $conn->error;
                    } else {
                        // Display providers dynamically
                        if ($result->num_rows > 0) {
                            echo '<ul>';
                            while ($row = $result->fetch_assoc()) {
                                echo '<li>' . $row['username'] . '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo "<p>Aucun fournisseur trouvé.</p>";
                        }
                    }

                    // Close database connection
                    $conn->close();
                    ?>
                </div>
            </div>
        </section>
        <section class="dashboard-section">
            <div class="form-container">
                <h3>Ajouter un Nouveau Fournisseur</h3>
                <form action="add_provider.php" method="POST">
                    <label for="username">Nom d'utilisateur :</label>
                    <input type="text" id="username" name="username" required>

                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit">Ajouter</button>
                </form>
            </div>
        </section>
        <section class="dashboard-section">
            <div class="form-container">
                <h3>Section à Ajouter</h3>
                <!-- Placeholder content -->
                <p>Ceci est une nouvelle section ajoutée sans modifier ni supprimer quoi que ce soit.</p>
                <h4>Fournisseurs Disponibles</h4>
                <!-- PHP code to fetch and display providers -->
                <section class="dashboard-section">
    <h2>Fournisseurs</h2>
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

    // Fetch providers from database
    $sql = "SELECT id, username FROM providers";
    $result = $conn->query($sql);

    // Check if query was successful and result set is valid
    if ($result === false) {
        echo "Erreur de requête SQL : " . $conn->error;
    } else {
        // Display providers dynamically
        if ($result->num_rows > 0) {
            echo '<ul>';
            while ($row = $result->fetch_assoc()) {
                echo '<li>' . $row['username'] . ' <form action="delete_provider.php" method="POST" style="display: inline;">
                        <input type="hidden" name="provider_id" value="' . $row['id'] . '">
                        <button type="submit" id="delebtn" style="margin-left: 10px;">Supprimer</button>
                    </form></li>';
            }
            echo '</ul>';
        } else {
            echo "<p>Aucun fournisseur trouvé.</p>";
        }
    }

    // Close database connection
    $conn->close();
    ?>
</section>

            </div>
        </section>
    </main>
    <footer>
        <div class="container">
            <p>&copy; 2024 Super Admin Dashboard. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
