<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <title>Credit Card Payment</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');

    body {
        
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    }
    .alert {
      background-color: green;
      color: #fff;
      text-align: center;
      padding: 10px;
      border-radius: 4px;
      display: none;
      margin-top: 20px;
    }

    .container {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 320px;
      max-width: 100%;
    }

    h2 {
      text-align: center;
      color: #2c4c74;
      font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    }

    .form-group {
      position: relative;
      margin-bottom: 20px;
    }

    label {
      color: #333;
    }

    input[type="text"], input[type="number"], input[type="date"] {
      width: calc(100% - 30px);
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
      font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    }

    input[type="text"]:focus, input[type="number"]:focus, input[type="date"]:focus {
      outline: none;
      border-color: #2c4c74;
      font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    }

    i {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #ccc;
      font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    }

    button {
      background-color: #2c4c74;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      width: 100%;
      margin-top: 20px;
      font-family: "Titillium Web", sans-serif;
    font-weight: 600;
    font-style: normal;
    }

    button:hover {
      background-color: #1a354e;
    }

    .alert {
      background-color: green;
      color: #fff;
      text-align: center;
      padding: 10px;
      border-radius: 4px;
      display: none;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Credit Card Payment</h2>
    <form id="payment-form" action="submit_payment.php" method="POST">

      <div class="form-group">
        <label for="card-number">Card Number</label>
        <input type="text" id="card-number" name="card-number" pattern="[0-9]{16}" maxlength="16" inputmode="numeric" required>
        <i class="fas fa-credit-card"></i>
      </div>
      <div class="form-group">
        <label for="card-name">Cardholder Name</label>
        <input type="text" id="card-name" name="card-name" required>
        <i class="far fa-user"></i>
      </div>
      <div class="form-group">
        <label for="expiry-date">Expiry Date</label>
        <input type="date" id="expiry-date" name="expiry-date" required>
        <i class="far fa-calendar-alt"></i>
      </div>
      <div class="form-group">
        <label for="cvv">CVV</label>
        <input type="text" id="cvv" name="cvv" pattern="[0-9]{3}" maxlength="3" inputmode="numeric" required>
        <i class="fas fa-lock"></i>
      </div>
      <button type="submit">Pay Now</button>
    </form>
    <div class="alert" id="payment-success">
      Payment successful! Thank you.
    </div>
  </div>

  <script>
    document.getElementById('payment-form').addEventListener('submit', function(event) {
    event.preventDefault();

    let formData = new FormData(event.target);
    let form = event.target;

    fetch('submit_payment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        // Show alert with the response message
        window.alert(data);
        // Clear the form fields
        form.reset();
    })
    .catch(error => {
        console.error('Error:', error);
    });
});


  </script>
</body>
</html>
