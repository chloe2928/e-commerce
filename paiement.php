<?php
session_start();
include 'bdd.php';

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    header("Location: connexion.php?redirect=checkout.php");
    exit;
}

// Vérifie que le panier et les infos de commande existent
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

if (!isset($_SESSION['address']) || !isset($_SESSION['payment_method'])) {
    header("Location: checkout.php");
    exit;
}

$cart_items = $_SESSION['cart'];
$address = $_SESSION['address'];
$payment_method = $_SESSION['payment_method'];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupère l'id de l'utilisateur connecté
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
    $stmt->execute([':username' => $_SESSION['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "Utilisateur introuvable.";
        exit;
    }
    $user_id = $user['id'];

    // Compte les quantités de chaque produit dans le panier
    $quantities = array_count_values($cart_items);
    $product_ids = array_keys($quantities);

    // Récupère les infos (prix) des produits du panier
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($products)) {
        echo "Panier invalide.";
        exit;
    }

    // Démarre une transaction pour garantir la cohérence
    $pdo->beginTransaction();

    // Insère la commande
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_date, address, payment_method, status) 
                            VALUES (:user_id, NOW(), :address, :payment_method, 'processing')");
    $stmt->execute([
        ':user_id' => $user_id,
        ':address' => $address,
        ':payment_method' => $payment_method
    ]);

    $order_id = $pdo->lastInsertId();

    // Insère chaque produit du panier dans order_items
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) 
                                VALUES (:order_id, :product_id, :quantity, :price)");

    foreach ($products as $product) {
        $stmtItem->execute([
            ':order_id' => $order_id,
            ':product_id' => $product['id'],
            ':quantity' => $quantities[$product['id']],
            ':price' => $product['price']
        ]);
    }

    $pdo->commit();

    // Vide le panier et les infos de commande temporaires
    unset($_SESSION['cart']);
    unset($_SESSION['address']);
    unset($_SESSION['payment_method']);

    // Redirige vers la page Mon Compte pour voir la commande
    header("Location: compte.php?commande=success");
    exit;

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Erreur lors de l'enregistrement de la commande : " . $e->getMessage();
    exit;
}