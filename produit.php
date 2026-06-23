<?php
session_start();
include 'bdd.php';
 
// Ajout au panier
$success_message = "";
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $product_id;
    $success_message = "Produit ajouté au panier ! 🛒";
}
 
// Vérifie l'ID en GET
if (!isset($_GET['id'])) {
    echo "Produit introuvable.";
    exit;
}
 
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    // On récupère la même colonne "image" que dans index.php — même chemin, même photo
    $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
 
    if (!$product) {
        echo "Produit introuvable.";
        exit;
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | Glow Up By Chloé</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
 
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #fff9fb;
            color: #3a3a3a;
        }
 
        .breadcrumb {
            padding: 20px 40px;
            font-size: 0.85rem;
            color: #999;
        }
 
        .breadcrumb a { color: #cc3366; text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
 
        .product-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px 40px 80px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }
 
        /* IMAGE SIDE */
        .product-image-container {
            background: #fdf1f5;
            border-radius: 24px;
            overflow: hidden;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ffe0ec;
        }
 
        .product-image-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 30px;
            transition: transform 0.4s ease;
        }
 
        .product-image-container:hover img {
            transform: scale(1.04);
        }

        <?php if ((int)$product['id'] === 9): ?>
        /* Correctif spécifique pour le produit Fixateur (id=9) qui a trop d'espace vide en bas */
        .product-image-container img {
            object-fit: cover;
            object-position: top center;
            padding: 0;
        }
        <?php endif; ?>
 
        /* INFO SIDE */
        .product-info {
            padding-top: 10px;
        }
 
        .product-tag {
            display: inline-block;
            background: rgba(204,51,102,0.1);
            color: #cc3366;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 30px;
            margin-bottom: 16px;
        }
 
        .product-info h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #1a1a2e;
            line-height: 1.25;
            margin-bottom: 16px;
        }
 
        .product-info .price {
            font-size: 2rem;
            font-weight: 700;
            color: #cc3366;
            margin-bottom: 28px;
        }
 
        .divider {
            height: 1px;
            background: #ffe0ec;
            margin: 24px 0;
        }
 
        .product-info .description {
            font-size: 0.95rem;
            color: #777;
            line-height: 1.7;
            margin-bottom: 28px;
        }
 
        .success-toast {
            background: #e6f9ec;
            color: #1a7a3a;
            border: 1px solid #b2e8c0;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
 
        .btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
 
        .btn-cart {
            flex: 1;
            min-width: 160px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(204,51,102,0.3);
            transition: all 0.3s ease;
        }
 
        .btn-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(204,51,102,0.4);
        }
 
        .btn-fav {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: white;
            border: 2px solid #ffd4e4;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
 
        .btn-fav:hover, .btn-fav.favorited {
            background: #fff0f4;
            border-color: #cc3366;
        }
 
        .features-list {
            list-style: none;
            margin-top: 24px;
        }
 
        .features-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.88rem;
            color: #666;
            margin-bottom: 8px;
        }
 
        .features-list li::before {
            content: '✓';
            color: #cc3366;
            font-weight: 700;
        }
 
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #cc3366;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 30px;
            transition: gap 0.2s;
        }
 
        .back-link:hover { gap: 10px; }
 
        @media (max-width: 768px) {
            .product-page {
                grid-template-columns: 1fr;
                padding: 20px 20px 60px;
                gap: 30px;
            }
            .breadcrumb { padding: 16px 20px; }
        }
    </style>
</head>
<body>
 
<?php include 'navbar.php'; ?>
 
<div class="breadcrumb">
    <a href="index.php">Boutique</a> › <?php echo htmlspecialchars($product['name']); ?>
</div>
 
<div class="product-page">
 
    <!-- IMAGE — même source que index.php -->
    <div class="product-image-container">
        <img src="<?php echo htmlspecialchars($product['image']); ?>"
             alt="<?php echo htmlspecialchars($product['name']); ?>"
             onerror="this.src='image.php?id=<?php echo $product['id']; ?>'" />
    </div>
 
    <!-- INFO -->
    <div class="product-info">
        <span class="product-tag">Beauté & Soins</span>
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <div class="price">€<?php echo number_format($product['price'], 2); ?></div>
 
        <div class="divider"></div>
 
        <?php if (!empty($success_message)): ?>
            <div class="success-toast"><?php echo $success_message; ?></div>
        <?php endif; ?>
 
        <p class="description">
            Profitez de ce produit soigneusement sélectionné pour sublimer votre routine beauté quotidienne.
        </p>
 
        <form method="post">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="btn-group">
                <button type="submit" name="add_to_cart" class="btn-cart">🛒 Ajouter au panier</button>
                <button type="button" class="btn-fav" id="fav-btn" aria-label="Ajouter aux favoris">♡</button>
            </div>
        </form>
 
        <ul class="features-list">
            <li>Livraison rapide 24–48h</li>
            <li>Retours gratuits sous 30 jours</li>
            <li>Produit testé et certifié</li>
        </ul>
 
        <a href="index.php" class="back-link">← Retour à la boutique</a>
    </div>
</div>
 
<?php include 'footer.php'; ?>
 
<script>
    // Favoris pour cette page produit
    const FAV_KEY = 'glowup_favorites';
    const productId = '<?php echo $product['id']; ?>';
    const favBtn = document.getElementById('fav-btn');
 
    function updateFavBtn() {
        const favs = JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
        const isFav = favs.includes(productId);
        favBtn.textContent = isFav ? '❤️' : '♡';
        favBtn.classList.toggle('favorited', isFav);
    }
 
    favBtn.addEventListener('click', () => {
        let favs = JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
        favs = favs.includes(productId) ? favs.filter(f => f !== productId) : [...favs, productId];
        localStorage.setItem(FAV_KEY, JSON.stringify(favs));
        updateFavBtn();
        const badge = document.getElementById('fav-badge');
        if (badge) {
            badge.textContent = favs.length;
            badge.style.display = favs.length > 0 ? 'flex' : 'none';
        }
    });
 
    updateFavBtn();
</script>
 
</body>
</html>