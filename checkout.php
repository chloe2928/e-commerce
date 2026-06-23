<?php
session_start();

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    header("Location: connexion.php?redirect=checkout.php");
    exit;
}

// Vérifie si le panier est vide
$cart_items = $_SESSION['cart'] ?? [];

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalisation de l'Achat | Glow Up</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff5f8;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #cc3366;
        }

        form {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            background-color: #cc3366;
            color: white;
            padding: 12px 20px;
            margin-top: 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #a82d54;
        }

        .summary {
            text-align: center;
            margin-bottom: 20px;
        }

        .summary p {
            font-size: 1.1em;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Finalisation de l'Achat</h1>

<div class="summary">
    <p>🛍️ Vous avez <strong><?php echo count($cart_items); ?></strong> article(s) dans votre panier.</p>
</div>

<form method="post" action="commande.php">
    <label for="address">Adresse de livraison :</label>
    <input type="text" id="address" name="address" required>

    <label for="payment">Méthode de paiement :</label>
    <select id="payment" name="payment_method">
        <option value="credit_card">💳 Carte de Crédit</option>
        <option value="paypal">🅿️ PayPal</option>
    </select>

    <button type="submit">Finaliser l'Achat</button>
</form>

<?php include 'footer.php'; ?>

</body>
</html>