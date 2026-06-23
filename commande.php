<?php
session_start();

// Vérifie que le panier existe et est un tableau
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Vérifie que le formulaire vient bien de checkout
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit;
}

// Sécurisation des données
$address = isset($_POST['address']) ? htmlspecialchars(trim($_POST['address'])) : '';
$payment_method = $_POST['payment_method'] ?? '';

if (empty($address) || empty($payment_method)) {
    header("Location: checkout.php");
    exit;
}

// Sauvegarde
$_SESSION['address'] = $address;
$_SESSION['payment_method'] = $payment_method;

// 🔥 Calcul du total sécurisé
$total = 0;

foreach ($_SESSION['cart'] as $item) {
    if (is_array($item)) {

        $price = isset($item['price']) ? (float)$item['price'] : 0;
        $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 1;

        $total += $price * $quantity;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement | Glow Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff5f8;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #cc3366;
        }

        .total {
            background: #ffe6f0;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            background: #cc3366;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            width: 100%;
            cursor: pointer;
        }

        button:hover {
            background: #a82d54;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Paiement</h2>

<?php if ($payment_method === 'credit_card'): ?>

    <form method="post" action="paiement.php">
        <label>Nom sur la carte</label>
        <input type="text" name="card_name" required>

        <label>Numéro de carte</label>
        <input type="text" name="card_number" maxlength="16" required>

        <label>Date d'expiration (MM/AA)</label>
        <input type="text" name="expiry" required>

        <label>CVV</label>
        <input type="text" name="cvv" maxlength="3" required>

        <button type="submit">Payer</button>
    </form>

<?php elseif ($payment_method === 'paypal'): ?>

    <div class="center">
        <p>Simulation redirection vers PayPal.</p>

        <form method="post" action="paiement.php">
            <input type="hidden" name="total" value="<?= $total ?>">
            <button type="submit">Continuer</button>
        </form>
    </div>

<?php else: ?>

    <p>Erreur de méthode de paiement.</p>

<?php endif; ?>

</div>

</body>
</html>