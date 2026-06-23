<?php
session_start();
include 'bdd.php';
 
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT id, name, image, price FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}
 
$cart_items = $_SESSION['cart'] ?? [];
$total = 0;
 
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: panier.php"); exit;
}
if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][] = $_POST['product_id'];
    header("Location: panier.php"); exit;
}
if (isset($_POST['remove_item'])) {
    $key = array_search($_POST['item_id'], $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: panier.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier | Glow Up By Chloé</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
 
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff9fb;
            color: #3a3a3a;
        }
 
        .page-header {
            text-align: center;
            padding: 50px 20px 30px;
        }
 
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #1a1a2e;
        }
 
        .page-header h1 span { color: #cc3366; }
 
        .cart-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 30px 80px;
        }
 
        .cart-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #ffe0ec;
            box-shadow: 0 4px 20px rgba(204,51,102,0.07);
            margin-bottom: 28px;
        }
 
        .cart-table table {
            width: 100%;
            border-collapse: collapse;
        }
 
        .cart-table th {
            background: linear-gradient(135deg, #ffc0cb, #ffaabb);
            color: white;
            padding: 16px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            text-align: left;
        }
 
        .cart-table th:last-child, .cart-table td:last-child { text-align: center; }
 
        .cart-table td {
            padding: 18px 20px;
            border-bottom: 1px solid #fff0f4;
            vertical-align: middle;
            font-size: 0.9rem;
        }
 
        .cart-table tr:last-child td { border-bottom: none; }
        .cart-table tr:hover td { background: #fffafc; }
 
        .product-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }
 
        .product-cell img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border-radius: 10px;
            background: #fdf1f5;
            padding: 4px;
        }
 
        .product-name {
            font-weight: 600;
            color: #1a1a2e;
        }
 
        .price-cell { font-weight: 700; color: #cc3366; font-size: 1rem; }
 
        .action-btn {
            background: none;
            border: 1.5px solid #ffd4e4;
            color: #cc3366;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
 
        .action-btn:hover { background: #fff0f4; border-color: #cc3366; }
 
        .action-btn.remove { border-color: #ffd4d4; color: #e04360; }
        .action-btn.remove:hover { background: #fff5f5; border-color: #e04360; }
 
        /* Summary */
        .cart-summary {
            background: white;
            border-radius: 20px;
            border: 1px solid #ffe0ec;
            padding: 28px 32px;
            box-shadow: 0 4px 20px rgba(204,51,102,0.07);
        }
 
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 0.95rem;
            color: #666;
            border-bottom: 1px solid #fff0f4;
        }
 
        .summary-row:last-of-type { border-bottom: none; }
 
        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0 0;
            font-weight: 700;
            font-size: 1.25rem;
            color: #1a1a2e;
        }
 
        .summary-total span:last-child { color: #cc3366; }
 
        .summary-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }
 
        .btn-clear {
            padding: 12px 24px;
            background: white;
            border: 1.5px solid #ffd4e4;
            color: #cc3366;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }
 
        .btn-clear:hover { background: #fff0f4; border-color: #cc3366; }
 
        .btn-checkout {
            flex: 1;
            padding: 14px 28px;
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(204,51,102,0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
 
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(204,51,102,0.4);
        }
 
        .empty-cart {
            text-align: center;
            padding: 80px 20px;
        }
 
        .empty-cart .icon { font-size: 4rem; margin-bottom: 20px; }
 
        .empty-cart h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
 
        .empty-cart p { color: #999; font-size: 0.95rem; margin-bottom: 28px; }
 
        .btn-shop {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 6px 20px rgba(204,51,102,0.3);
            transition: all 0.3s;
        }
 
        .btn-shop:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(204,51,102,0.4); }
 
        @media (max-width: 600px) {
            .cart-container { padding: 0 16px 60px; }
            .cart-table th, .cart-table td { padding: 12px 10px; font-size: 0.8rem; }
        }
    </style>
</head>
<body>
 
<?php include 'navbar.php'; ?>
 
<div class="page-header">
    <h1>Mon <span>Panier</span> 🛒</h1>
</div>
 
<div class="cart-container">
 
<?php if (!empty($cart_items)): ?>
 
    <div class="cart-table">
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item_id):
                    $product = array_values(array_filter($products, fn($p) => $p['id'] == $item_id));
                    if (empty($product)) continue;
                    $product = $product[0];
                    $total += $product['price'];
                ?>
                <tr>
                    <td>
                        <div class="product-cell">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='image.php?id=<?php echo $product['id']; ?>'">
                            <span class="product-name"><?php echo htmlspecialchars($product['name']); ?></span>
                        </div>
                    </td>
                    <td class="price-cell">€<?php echo number_format($product['price'], 2); ?></td>
                    <td style="text-align:center;">
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="add_to_cart" class="action-btn" title="Ajouter un autre">+</button>
                        </form>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                            <button type="submit" name="remove_item" class="action-btn remove" title="Retirer">×</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
 
    <div class="cart-summary">
        <div class="summary-row">
            <span>Sous-total</span>
            <span>€<?php echo number_format($total, 2); ?></span>
        </div>
        <div class="summary-row">
            <span>Livraison</span>
            <span style="color:#22c55e;">Gratuite</span>
        </div>
        <div class="summary-total">
            <span>Total</span>
            <span>€<?php echo number_format($total, 2); ?></span>
        </div>
        <div class="summary-actions">
            <form method="post">
                <button type="submit" name="clear_cart" class="btn-clear">Vider le panier</button>
            </form>
            <a href="checkout.php" class="btn-checkout">Finaliser la commande →</a>
        </div>
    </div>
 
<?php else: ?>
    <div class="empty-cart">
        <div class="icon">🛍️</div>
        <h2>Votre panier est vide</h2>
        <p>Découvrez nos produits beauté et ajoutez vos coups de cœur !</p>
        <a href="index.php" class="btn-shop">Explorer la boutique</a>
    </div>
<?php endif; ?>
 
</div>
 
<?php include 'footer.php'; ?>
 
</body>
</html>