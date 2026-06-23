<?php
session_start();
include 'bdd.php';

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

// Initialiser le panier
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ajouter un produit
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $_SESSION['cart'][] = $product_id;
    header("Location: cart.php");
    exit;
}

// Supprimer un produit
if (isset($_POST['remove_item'])) {
    $item_id = intval($_POST['item_id']);
    $key = array_search($item_id, $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Réindexation
    }
    header("Location: cart.php");
    exit;
}

// Vider le panier
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Charger les produits du panier
$cart_items = $_SESSION['cart'];
$products_in_cart = [];
$total = 0;

if (!empty($cart_items)) {
    $placeholders = implode(',', array_fill(0, count($cart_items), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($cart_items);
    $products_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Compter chaque produit par ID
    $quantities = array_count_values($cart_items);

    foreach ($products_raw as $product) {
        $product_id = $product['id'];
        $product['quantity'] = $quantities[$product_id];
        $product['subtotal'] = $product['price'] * $product['quantity'];
        $products_in_cart[] = $product;
        $total += $product['subtotal'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Panier | Glow Up</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff5f8;
            margin: 0;
            padding: 0 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #cc3366;
            margin: 40px 0 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: center;
        }
        th {
            background-color: #ffc0cb;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #fff0f4;
        }
        img {
            width: 70px;
            border-radius: 5px;
        }
        .actions form {
            display: inline-block;
            margin: 5px;
        }
        .actions button {
            background-color: #ff6681;
            border: none;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
        }
        .actions button:hover {
            background-color: #e04360;
        }
        .total {
            text-align: right;
            font-weight: bold;
            font-size: 1.2em;
            margin-top: 20px;
            color: #b02c5e;
        }
        .btn-panier {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-panier button {
            background-color: #cc3366;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-panier button:hover {
            background-color: #a3274f;
        }
        .back-link {
            display: block;
            text-align: center;
            margin: 30px 0;
            color: #cc3366;
            font-weight: bold;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Votre Panier</h1>

<?php if (!empty($products_in_cart)): ?>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom du Produit</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products_in_cart as $product): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt=""></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td>€<?php echo number_format($product['price'], 2); ?></td>
                    <td><?php echo $product['quantity']; ?></td>
                    <td>€<?php echo number_format($product['subtotal'], 2); ?></td>
                    <td class="actions">
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="add_to_cart">Ajouter</button>
                        </form>
                        <form method="post">
                            <input type="hidden" name="item_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="remove_item">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="total">Total : €<?php echo number_format($total, 2); ?></p>

    <div class="btn-panier">
        <form method="post">
            <button type="submit" name="clear_cart">Vider le Panier</button>
        </form>
        <form method="get" action="checkout.php">
            <button type="submit">Finaliser la Commande</button>
        </form>
    </div>

<?php else: ?>
    <p style="text-align: center; color: #999; margin-top: 50px;">🛍️ Votre panier est vide.</p>
<?php endif; ?>

<a href="index.php" class="back-link">← Retour au Catalogue</a>

<?php include 'footer.php'; ?>

</body>
</html>
