<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/merchy-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    <title>Tableau de bord utilisateur</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        /* Body Styling */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f3f3f3;
            color: #333;
        }
        /* Header Styling */
        header {
            background-color: #232f3e;
            color: #fff;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            font-size: 1.5rem;
            font-weight: 500;
        }
        header button {
            background-color: #ff9900;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 5px;
        }
        header button:hover {
            background-color: #f90;
        }
        /* Main Layout */
        main {
            display: flex;
            justify-content: space-between;
            padding: 20px;
        }
        .product-list, .cart {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .product-list {
            flex: 3;
            margin-right: 20px;
        }
        .cart {
            flex: 1;
            position: sticky;
            top: 20px;
        }
        /* Product Cards */
        .product-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .product-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 10px; /* Adjust padding */
            width: calc(25% - 20px); /* Make product card smaller */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .product-card img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .product-card h3 {
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: #232f3e;
        }
        .product-card p {
            margin-bottom: 15px;
        }
        .product-card button {
            background-color: #ff9900;
            color: #fff;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        .product-card button:hover {
            background-color: #f90;
        }
        .product-card:hover {
            transform: scale(1.03);
        }
        /* Cart Styling */
        .cart h2 {
            font-size: 1.2rem;
            color: #232f3e;
            margin-bottom: 20px;
        }
        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-height: 300px;
            overflow-y: auto;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #fafafa;
        }
        .cart-item img {
            width: 50px;
            height: auto;
            margin-right: 10px;
        }
        .cart-item-details {
            flex-grow: 1;
            margin-right: 10px;
        }
        .cart-item h3 {
            font-size: 1rem;
            margin-bottom: 5px;
        }
        .delete-button {
            background-color: #e42222;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
        .delete-button:hover {
            background-color: #fd1b1b;
        }
        /* Checkout Button */
        #checkoutBtn {
            background-color: #ff9900;
            color: #fff;
            border: none;
            padding: 10px;
            width: 100%;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        #checkoutBtn:hover {
            background-color: #f90;
        }
        /* Footer Styling */
        footer {
            background-color: #232f3e;
            color: #fff;
            text-align: center;
            padding: 15px;
            margin-top: 20px;
        }
        /* Responsive Design */
        @media screen and (max-width: 768px) {
            main {
                flex-direction: column;
                align-items: center;
            }
            .product-list {
                margin-bottom: 20px;
            }
            .product-card {
                width: 100%;
            }
            .cart {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<header>
    <h1>Bienvenue sur Votre Tableau de Bord</h1>
    <form id="logoutForm" method="post" action="userout.php">
        <button id="logoutBtn" type="submit" name="logout">Déconnexion</button>
    </form>
</header>

<main>
    <section class="product-list">
        <h2>Produits Disponible</h2>
        <div class="product-cards">
            <!-- Les cartes des produits seront générées dynamiquement ici -->
        </div>
    </section>

    <section class="cart">
        <h2>Panier d'Achat</h2>
        <div class="cart-items" id="cartItems">
            <!-- Les articles du panier seront peuplés dynamiquement ici -->
        </div>
        <br>
        <br>
        <div style="text-align: center;">
            <button id="checkoutBtn">Passer à la caisse</button>
        </div>
    </section>
</main>

<footer>
    <p>&copy; 2024 Votre Entreprise. Tous droits réservés.</p>
</footer>

<script>
    // Variable to keep track of the total price
    let totalPrice = 0;

    // Fetch products from the server
    fetch('fetch_products.php')
        .then(response => response.json())
        .then(products => {
            const productCardsContainer = document.querySelector('.product-cards');
            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    <img src="${product.image}" alt="${product.name}">
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                    <p>${product.price}DH</p>
                    <button onclick="addToCart(${product.id}, '${product.name}', ${product.price}, '${product.image}')">Ajouter au panier</button>
                `;
                productCardsContainer.appendChild(productCard);
            });
        });

    // Add to cart function
    function addToCart(id, name, price, image) {
        const cartItemsContainer = document.getElementById('cartItems');
        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
            <img src="${image}" alt="${name}">
            <div class="cart-item-details">
                <h3>${name}</h3>
                <p>${price}DH</p>
            </div>
            <button class="delete-button" onclick="removeFromCart(this, ${price})">Supprimer</button>
        `;
        cartItemsContainer.appendChild(cartItem);

        // Update the total price
        totalPrice += price;
        displayTotalPrice();
    }

    // Remove from cart function
    function removeFromCart(button, price) {
        const cartItem = button.parentElement;
        cartItem.remove();

        // Update the total price
        totalPrice -= price;
        displayTotalPrice();
    }

    // Function to display the total price
    function displayTotalPrice() {
        const totalPriceElement = document.getElementById('totalPrice');
        if (!totalPriceElement) {
            const totalPriceContainer = document.createElement('div');
            totalPriceContainer.id = 'totalPrice';
            totalPriceContainer.style.textAlign = 'center';
            totalPriceContainer.style.marginTop = '20px';
            totalPriceContainer.style.fontSize = '1.2em';
            totalPriceContainer.innerHTML = `Total: ${totalPrice.toFixed(2)}DH`;
            document.querySelector('.cart').appendChild(totalPriceContainer);
        } else {
            totalPriceElement.innerHTML = `Total: ${totalPrice.toFixed(2)}DH`;
        }
    }

    // Checkout button logic
    const checkoutBtn = document.getElementById('checkoutBtn');
    checkoutBtn.onclick = function() {
        const paymentOptions = `
            Choisissez une option de paiement:
            1. PayPal
            2. Carte de Crédit
        `;
        const selectedOption = prompt(paymentOptions);
        
        if (selectedOption === '1') {
            redirectToPayPal();
        } else if (selectedOption === '2') {
            redirectToCredit();
        } else {
            alert("Option non valide, veuillez réessayer.");
        }
    };



    // Handle PayPal button click
    function redirectToPayPal() {
        window.location.href = 'https://www.paypal.com';
    }

    function redirectToCredit() {
        window.location.href = 'paymentcredit.php';
    }

    // Send cart data to the server to update stock
    fetch('update_stock.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ products: cart }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Order placed successfully!');
            // Clear the cart and update the UI
            cart = [];
            totalPrice = 0;
            document.getElementById('cartItems').innerHTML = '';
            displayTotalPrice();
        } else {
            alert('There was an error placing your order. Please try again.');
        }
    });
</script>
</body>
</html>
