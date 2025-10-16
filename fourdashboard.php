<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    <title>Tableau de bord du Fournisseur</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');
        body {
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;

        }

        header {
            background-color: #2c4c74;
            color: #fff;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
        }

        header h1 {
            margin: 0;
        }

        main {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
        }

        .form-container, .product-list {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            flex: 1 1 45%;
            margin: 20px;
            min-width: 300px;
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
        }

        .form-container h2, .product-list h2 {
            margin-bottom: 15px;
            color: #2c4c74;
        }

        form {
            display: flex;
            flex-direction: column;
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
        }

        form label {
            margin-bottom: 10px;
            color: #333;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="file"],
        form textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
 
        }

        form button {
            background-color: #2c4c74;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            width: 150px;
            font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
        }

        form button:hover {
            background-color: #e45f22e1;
        }

        .product-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            width: calc(33.333% - 20px);
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card img {
            max-width: 100%;
            height: auto;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .product-card h3 {
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        .product-card p {
            font-size: 1em;
            margin-bottom: 10px;
        }

        .product-card .pending-message {
            background-color: red;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
            margin-bottom: 10px;
        }

        .delete-button {
            background-color: #e42222e1;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            margin-left: 35px;
        }

        .delete-button:hover {
            background-color: #fd1b1b;
        }

        header button#logoutBtn {
            background-color: #e42222e1;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        header button#logoutBtn:hover {
            background-color: #fd1b1b;
        }

        footer {
            background-color: #2c4c74;
            color: #fff;
            text-align: center;
            padding: 15px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            main {
                flex-direction: column;
                align-items: center;
            }

            .form-container, .product-list {
                flex: 1 1 100%;
                max-width: 90%;
                margin: 10px;
            }
            .delete-button {
                margin-left: 75px;
            }

            .product-card {
                width: calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .product-card {
                width: calc(100% - 20px);
            }
            .delete-button {
                margin-left: 65px;
            }

            #imgapp {
                position: relative;
                right: 86px;
        }
            
        }

        #imgapp {
            width: 350px;
            margin-left: 90px;
        }
 
 #btnapprv {
    cursor: not-allowed;
 }



    </style>
</head>
<body>
    <header>
        <h1>Tableau de Bord du Fournisseur</h1>
        <form action="fornlogout.php" method="get">
            <button id="logoutBtn">Déconnexion</button>
        </form>
    </header>
    
    <main>
        <section class="form-container">
            <h2>Ajouter Produit</h2>
            <form id="productForm" action="add_product.php" method="POST" enctype="multipart/form-data">
                <label for="productName">Nom du Produit :</label>
                <input type="text" id="productName" name="productName" required>

                <label for="productPrice">Prix :</label>
                <input type="text" id="productPrice" name="productPrice" step="0.01" required>

                <label for="productDescription">Description :</label>
                <textarea id="productDescription" name="productDescription" rows="4"></textarea>

                <label for="productImage">Image :</label>
                <input type="file" id="productImage" name="productImage" >

                <button type="submit">Ajouter Produit</button>
            </form>
        </section>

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
        $sql_pending = "SELECT id, name, price, description, image FROM pending";
        $result_pending = $conn->query($sql_pending);

        // Check if query was successful and result set is valid
        if ($result_pending === false) {
            echo "Error executing query: " . $conn->error;
        } else {
            // Display pending products dynamically
            ?>
            <section class="product-list">
                <h2>Liste des Produits en Attente</h2>
                <div class="product-cards" id="pendingList">
                    <?php
                    if ($result_pending->num_rows > 0) {
                        while ($row_pending = $result_pending->fetch_assoc()) {
                            ?>
                            <div class="product-card">
                                <img src="<?php echo $row_pending['image']; ?>" alt="<?php echo $row_pending['name']; ?>">
                                <p class="pending-message">En attente d'approbation par l'administrateur</p>
                                <h3><?php echo $row_pending['name']; ?></h3>
                                <p><?php echo $row_pending['description']; ?></p>
                                <p>Prix: <?php echo $row_pending['price']; ?> DH</p>
                                <form action="delete_pending.php" method="POST">
                                    <input type="hidden" name="pending_id" value="<?php echo $row_pending['id']; ?>">
                                    <button type="submit" class="delete-button">Supprimer</button>
                                </form>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<p>Aucun produit en attente trouvé.</p>";
                    }
                    ?>
                </div>
            </section>
            <?php
        }

        // Fetch approved products from database
        $sql_approved = "SELECT id, name, price, description, image FROM products";
        $result_approved = $conn->query($sql_approved);

        // Check if query was successful and result set is valid
        if ($result_approved === false) {
            echo "Error executing query: " . $conn->error;
        } else {
            // Display approved products dynamically
            ?>
            <section class="product-list">
                <h2>Liste des Produits Approuvés</h2>
                <div class="product-cards" id="approvedList">
                    <?php
                    if ($result_approved->num_rows > 0) {
                        while ($row_approved = $result_approved->fetch_assoc()) {
                            ?>
                            <div class="product-card">
                                <img id="imgapp" src="<?php echo $row_approved['image']; ?>" alt="<?php echo $row_approved['name']; ?> ">
                                <h3><?php echo $row_approved['name']; ?></h3>
                                <p><?php echo $row_approved['description']; ?></p>
                                <p>Prix: <?php echo $row_approved['price']; ?> DH</p>
                                <form action="delete_product.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $row_approved['id']; ?>">
                                   <div id="btnapprv"><h3 style="text-align : center; background-color: green; color : white; padding:10px">Approved</h3></div>
                                </form>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<p>Aucun produit approuvé trouvé.</p>";
                    }
                    ?>
                </div>
            </section>
            <?php
        }

        // Close database connection
        $conn->close();
        ?>
    </main>
    
    <footer>
        <p>&copy; 2024 RESTA . Tous droits réservés.</p>
    </footer>
</body>
</html>
