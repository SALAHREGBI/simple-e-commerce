<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styl.css">

    <link rel="icon" type="image/x-icon" href="img/merchy-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <title>Merchy</title>
    <style>  
    .fixed-btn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #d0a52e;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        text-align: center;
        line-height: 50px; 
        font-size: 14px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        z-index: 1000;
        font-family: Arial, sans-serif;
    font-family: "Titillium Web", sans-serif;
  font-weight: 600;
  font-style: normal;
    }
    
    .fixed-btn:hover {
        background-color: #0056b3;
    }
    .cards {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.cards-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px; /* Adjust the gap between cards as needed */
}

.card {
    width: calc(33.33% - 20px); /* Adjust the width of each card */
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: transform 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* Ensures content spaced within card */
}

.card:hover {
    transform: translateY(-5px);
}

.card-content {
    padding-top: 10px;
}

.card-title {
    font-size: 1.5rem;
    margin-bottom: 10px;
}

.card-description {
    font-size: 1rem;
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #d0a52e;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    line-height: 1; /* Ensures consistent height across buttons */
}



.container {
    width: 80%;
    margin: 0 auto;
}

.product-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: space-between;
}

.product-card {
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 20px;
    text-align: center;
    width: calc(33.333% - 20px); /* Adjust for margin */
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

.product-card button {
    background-color: #2c4c74;
    color: #fff;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 5px;
}

.product-card button:hover {
    background-color: #d0a52e;
}

.textbody {
    text-align: center;
    margin-bottom: 20px; /* Adjust this value as needed */
}

.buttons-container {
    text-align: center;
    margin-top: 20px; /* Adjust this value as needed */
}

.styled-button {
    background-color: #2c4c74;
    color: #fff;
    border: none;
    padding: 10px 20px;
    margin: 5px; /* Add margin between buttons */
    cursor: pointer;
    border-radius: 5px;
}

.styled-button:hover {
    background-color: #d0a52e;
}


.form-popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border: 2px solid #333;
    z-index: 9;
    background-color: #f9f9f9;
    padding: 20px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
}

.form-container {
    max-width: 300px;
    padding: 10px;
}

.form-container input[type="text"], .form-container input[type="email"] {
    width: 100%;
    padding: 12px;
    margin: 5px 0 10px 0;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

.form-container .btn {
    background-color: #2785ff;
    color: white;
    padding: 14px 20px;
    border: none;
    cursor: pointer;
    width: 100%;
    margin-bottom: 10px;
    opacity: 0.8;
}

.form-container .cancel {
    background-color: #ff0000;
}

.form-container .btn:hover, .open-button:hover {
    opacity: 1;
}

.styled-button {
  background-color: rgb(233, 33, 26);
  color: #fff;
  border: none;
  padding: 10px 20px;
  cursor: pointer;
  font-size: 16px;
  border-radius: 5px;
  margin-bottom: 10px;
  font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
}

.login-form {
  display: none;
  max-width: 300px;
  margin: 0 auto;
  padding: 20px;
  background-color: #f2f2f2;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.login-form h2 {
  text-align: center;
  margin-bottom: 20px;
  color: rgb(233, 33, 26);
}

.input-field {
  width: calc(100% - 20px);
  padding: 10px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 3px;
}



@media (max-width: 768px) {
    .cards-row {
        flex-direction: column;
        align-items: center;
    }

    .card {
        width: calc(100% - 40px); /* Full width minus padding */
        margin-bottom: 20px; /* Adjust margin between cards */
    }
    .fixed-btn {
        margin-bottom: 70px;
    }
    #loginBtn {
        font-size: 10px;
    }
}

@media (max-width: 768px) {
            .product-cards {
                flex-direction: column;
                align-items: center;
            }

            .product-card {
                width: calc(100% - 40px); /* Full width minus padding */
                margin-bottom: 20px; /* Adjust margin between cards */
            }
        }

    </style>
</head>
<body>
    



    <nav>
        <img src="img/merchy-logo.png" alt="" width="60px">
        <ul>
            <li><a href="#">Accueil</a></li>
            <li><a href="#about-section">À propos</a></li>
            <li><a href="#nospr">nos produits</a></li>
            <li><a href="#special-form">Contact</a></li>
            <li><a href="signupform.php">créer un compte</a></li>
            <li><a href="Fournisseurslogin.php">se connecter en tant que fournisseur</a></li>
        </ul>
    </nav>
   
    <button class="fixed-btn" onclick="backToTop()" aria-label="En haut">
        <i class="fas fa-arrow-up"></i>
    </button>
<br>
<br>



    <div class="container" id="accueil">
   <!--<img src="img/store" alt="Image de corps" id="bodyimg">
    ---> 
    
        <div>
            
           <div class="buttons-container">
  <button class="styled-button" style="background-color: green;" id="loginBtn">
    <a href="signupform.php" style="color : white">Connectez-vous en tant qu'utilisateur</a>
  </button>
</div>
        </div>
    </div>
   
    <br><br>
    <br><br>

    <div id="about-section">
        <div id="services"></div>
        <h1 id="aboutus" class="contact-title">Nos Services</h1>
        <br>
    
        <div class="cards">
            <div class="cards-row">
                <div class="card">
                    <i class="fas fa-shopping-bag fa-4x"></i>
                    <div class="card-content">
                        <h3 class="card-title">Livraison de Mode Éthique</h3>
                        <p class="card-description">Nous sommes spécialisés dans la livraison de vêtements éthiques directement à votre porte. Notre sélection soigneusement choisie garantit des articles de mode stylés et responsables.</p>
                    </div>
                </div>
    
                <div class="card">
                    <i class="fas fa-user-tie fa-4x"></i>
                    <div class="card-content">
                        <h3 class="card-title">Conseils de Mode</h3>
                        <p class="card-description">Nos experts fournissent des conseils de mode personnalisés pour vous aider à exprimer votre style. Obtenez des astuces et du soutien pour créer des looks qui vous correspondent.</p>
                       
                    </div>
                </div>
    
                <div class="card">
                    <i class="fas fa-comment-dots fa-4x"></i>
                    <div class="card-content">
                        <h3 class="card-title">Expérience de la Mode Durable</h3>
                        <p class="card-description">Découvrez des articles de mode créés avec les matières les plus durables. Nous mettons en relation les créateurs écoresponsables et les consommateurs soucieux de l'environnement.</p>
                        
                    </div>
                </div>
            </div>
            <div class="cards-row">
                <div class="card">
                    <i class="fas fa-globe fa-4x"></i>
                    <div class="card-content">
                        <h3 class="card-title"> Livraison de Collections Exclusives</h3>
                        <p class="card-description">Nous livrons une variété de collections exclusives pour renouveler votre garde-robe avec des pièces tendance et incontournables.</p>
                       
                    </div>
                </div>
    
                <div class="card">
                    <i class="fas fa-gift fa-4x"></i>
                    <div class="card-content">
                        <h3 class="card-title"> Livraison de Collections Exclusives</h3>
                        <p class="card-description">Nous livrons une variété de collections exclusives pour renouveler votre garde-robe avec des pièces tendance et incontournables.</p>
                       
                    </div>
                </div>
    
                <div class="card">
                    <i class="fas fa-running fa-4x"></i>
                    <div class="card-content">
                        <h3 class="card-title">Collections Sportwear</h3>
                        <p class="card-description">Découvrez nos collections sportwear conçues pour soutenir vos activités sportives tout en vous offrant un look dynamique et stylé.</p>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <section id="about">
            <div class="about-content">
                <h2 class="contact-title">À propos</h2>
                <p>Nous sommes spécialisés dans la création de vêtements éthiques et durables. Forts de notre expertise dans le secteur de la mode, nous mettons notre savoir-faire au service de nos clients pour offrir des pièces de qualité, stylées et respectueuses de l'environnement. Notre équipe passionnée s'engage à fournir des solutions mode personnalisées, adaptées aux besoins et aux goûts uniques de chaque client. Avec un engagement constant envers l'excellence et la satisfaction client, nous visons à surpasser les attentes à chaque étape, de la conception des vêtements à la livraison finale.</p>
                <div class="stats">
                    <span class="stat-item">Employés: <span id="employee-count" style="color: #d0a52e; font-size: 18px;">201</span></span> Et
                    <span class="stat-item">Membres associés: <span id="member-count" style="color: #d0a52e; font-size: 18px;">23</span></span>
                </div>
            </div>
        </section>
    </div>
    

<br>
<br>
<br>
<h2 class="contact-title" id="nospr">nos produits</h2>
<div class="container">
    <div class="product-cards">
        <div class="product-card">
            <img src="img/m.png" alt="Organic Almond Butter">
            <h3>Monkey D. Luffy Anime T-Shirt</h3>
            <p>100% polyester T-shirt featuring Luffy from One Piece. Perfect for men, women, and couples who love anime and cosplay.</p>
            <p>Price: 119.99 DH</p>
            <button class="buy-button" ><a href="signupform.php" style="color : white">Acheter maintenant</a></button>
        </div>
        <div class="product-card">
            <img src="img/a.jpeg" alt="Handcrafted Wooden Chair">
            <h3 style="margin-top: 105px;">Lightning T-Shirt</h3>
            <p>Durable, heavyweight unisex tee made from 100% USA cotton. Classic boxy fit with minimal shrinkage.</p>
            <p style="margin-bottom: 27px;">Price: 119.99 DH</p>
            <button class="buy-button" ><a href="signupform.php" style="color : white">Acheter maintenant</a></button>
        </div>
        <div class="product-card">
            <img src="img/a.png" alt="Organic Matcha Green Tea">
            <h3>Naruto Itachi Black T-Shirt</h3>
            <p>Cotton tee with Itachi artwork. Official Naruto Shippuden design.</p>
            <p style="margin-bottom: 27px;">Price: 119.99 DH</p>
            <button class="buy-button" ><a href="signupform.php" style="color : white">Acheter maintenant</a></button>
        </div>
        <div class="product-card">
            <img src="img/d.png" alt="Handmade Leather Wallet">
            <h3>John Wick T-Shirt - Black </h3>
            <p>Black short sleeve tee featuring John Wick with his name. Made from 100% ring-spun cotton. Officially licensed and printed to order.</p>
            <p style="margin-bottom: 27px;">Price: 119.99 DH</p>
            <button class="buy-button" ><a href="signupform.php" style="color : white">Acheter maintenant</a></button>
        </div>
        <div class="product-card">
            <img src="img/e.png" alt="Artisanal Ceramic Mug">
            <h3 style="margin-top: 20px;">Scarface Photo T-Shirt - Black </h3>
            <p>Black T-shirt featuring a Scarface photo print by Henry Tiger.</p>
            <p>Price: 119.99 DH</p>
            <button class="buy-button" ><a href="signupform.php" style="color : white">Acheter maintenant</a></button>
        </div>
        <div class="product-card">
            <img src="img/f.png" alt="Natural Soy Candle">
            <h3>The Neighbourhood Wiped Out! T-Shirt</h3>
            <p>100% cotton tee featuring artwork from The Neighbourhood's 2015 album Wiped Out!. Wash cold, dry low. Available in men's/unisex sizes.</p>
            <p style="margin-bottom: 18px;">Price: 119.99 DH</p>
            <button class="buy-button" ><a href="signupform.php" style="color : white">Acheter maintenant</a></button>
        </div>
    </div>
</div>
<br><br>
<br>
<br>
<br>
<h2 class="contact-title" id="contact" >Contactez-nous avec un message</h2>


<div class="container">
<section id="special-form"> 
    <h4 style="color: #d4d4d4;">vous pouvez nous soumettre une date pour une consultation si la date <br>est disponible nous vous informerons dans les 5h<br><br><br> <span style="color: #d0a52e;">Tous les champs sont requis *</span></h4>
    <br>
    <br>
    <form id="contactForm" action="submit_form.php" method="post">
        <div class="form-group">
            <label for="firstName">Prénom :</label>
            <input type="text" id="firstName" name="firstName" required>
        </div>
        <div class="form-group">
            <label for="lastName">Nom :</label>
            <input type="text" id="lastName" name="lastName" required>
        </div>
        <div class="form-group">
            <label for="email">E-mail :</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="phoneNumber">Numéro de téléphone :</label>
            <input type="tel" id="phoneNumber" name="phoneNumber" required>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse du lieu à construire&nbsp;<span style="color: rgb(255, 255, 255); font-size: 15px;"> (L'adresse doit être correcte)</span> :</label>
            <input type="text" id="adresse" name="adresse" required>
        </div>
        <div class="form-group">
            <label for="date">Date :</label>
            <input type="date" id="date" name="date" required>
        </div>
        <div class="form-group">
            <label for="message">Message :</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btnenv">Envoyer</button>
    </form>
</section>





</div>

<br>

<h2 class="contact-title">Contactez-nous avec notre numéro de téléphone</h2>
<br>
<div id="phone-cube">
  <h1>Appelez-nous : </h1>
  <h2 style="color: #d0a52e;" class="hvr">0601023876</h2>
  <br>
  <h3 style="font-size: 15px;">Notre support contact est disponible 12/24h sauf le dimanche</h3>
</div>
<br>
<br>
<br>

<footer class="footer" style="border-top: #d0a52e solid 3px;">
    <div class="footer-container">
        <p>&copy; 2024 WEBDONO tous droits réservés</p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="https://www.instagram.com" target="_blank" class="footer-link">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://www.facebook.com" target="_blank" class="footer-link">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://www.linkedin.com" target="_blank" class="footer-link">
            <i class="fab fa-linkedin-in"></i>
        </a>
        <a href="DONO@gmail.com" class="footer-link">
            <i class="fas fa-envelope"></i>
        </a>
    </div>
</footer>








<!--scrolling effect with js-->




<!--increasing with js-->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let employeeCount = 201;
        let memberCount = 23;
        
        const employeeCountElement = document.getElementById('employee-count');
        const memberCountElement = document.getElementById('member-count');
        
        function incrementCount(element, start, end) {
            let current = start;
            const increment = Math.ceil((end - start) / 100);
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= end) {
                    current = end;
                    clearInterval(timer);
                }
                element.textContent = current;
            }, 30);
        }
        
        incrementCount(employeeCountElement, 0, employeeCount);
        incrementCount(memberCountElement, 0, memberCount);
    });
</script>


<script>
    // Function to scroll to the top of the page smoothly
    function backToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>

<!--back to top with js-->



<script>
    // JavaScript function to scroll back to the top of the page
    function backToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>









<script src="js/main.js"></script>
</body>
</html>