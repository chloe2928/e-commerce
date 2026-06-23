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
 
$success_message = "";
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $product_id;
    $success_message = "Produit ajouté au panier ! 🛒";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Nos Produits | Glow Up By Chloé</title>
    <link rel="icon" type="image/x-icon" href="image/Michael_Myers1.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
 
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #fff9fb;
            color: #3a3a3a;
        }
 
        .page-header {
            text-align: center;
            padding: 54px 20px 30px;
        }
 
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
 
        .page-header h1 span { color: #cc3366; }
 
        .page-header p {
            color: #888;
            font-size: 1rem;
        }
 
        .success-toast {
            position: fixed;
            bottom: 28px;
            right: 28px;
            background: #cc3366;
            color: white;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 8px 24px rgba(204,51,102,0.3);
            animation: slideIn 0.4s ease;
            z-index: 9999;
        }
 
        @keyframes slideIn {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
 
        /* Filter bar */
        .filter-bar {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 0 20px 30px;
            flex-wrap: wrap;
        }
 
        .filter-bar input {
            padding: 10px 20px;
            border: 1.5px solid #ffd4e4;
            border-radius: 30px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
            width: 280px;
        }
 
        .filter-bar input:focus {
            border-color: #cc3366;
        }
 
        /* Product grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 28px;
            padding: 0 40px 60px;
            max-width: 1300px;
            margin: 0 auto;
        }
 
        .product-card {
            background: white;
            border: 1px solid #ffe0ec;
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
 
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(204,51,102,0.12);
        }
 
        .product-image-wrap {
            position: relative;
            height: 240px;
            background: #fdf1f5;
            overflow: hidden;
        }
 
        .product-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 16px;
            transition: transform 0.4s ease;
        }
 
        .product-card:hover .product-image-wrap img {
            transform: scale(1.05);
        }

        /* Correctif spécifique pour le produit Fixateur (id=9) qui a trop d'espace vide en bas */
        .product-card[data-id="9"] .product-image-wrap img {
            object-fit: cover;
            object-position: top center;
            padding: 0;
        }
 
        .favorite-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            background: white;
            border: 1.5px solid #ffd4e4;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            z-index: 2;
        }
 
        .favorite-btn:hover, .favorite-btn.favorited {
            background: #fff0f4;
            border-color: #cc3366;
        }
 
        .product-body {
            padding: 20px;
        }
 
        .product-body h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
 
        .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #cc3366;
            margin-bottom: 16px;
        }
 
        .product-actions {
            display: flex;
            gap: 10px;
        }
 
        .btn-view {
            flex: 1;
            padding: 10px;
            background: #fff5f8;
            color: #cc3366;
            border: 1.5px solid #ffc0cb;
            border-radius: 30px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
 
        .btn-view:hover {
            background: #fff0f4;
            border-color: #cc3366;
        }
 
        .btn-cart {
            flex: 1;
            padding: 10px;
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(204,51,102,0.2);
        }
 
        .btn-cart:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(204,51,102,0.3);
        }
 
        @media (max-width: 600px) {
            .product-grid { padding: 0 16px 40px; gap: 16px; }
            .page-header h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
 
<?php include 'navbar.php'; ?>
 
<div class="page-header">
    <h1>Notre <span>Boutique</span></h1>
    <p>Découvrez notre sélection de produits beauté & bien-être</p>
</div>
 
<?php if (!empty($success_message)): ?>
    <div class="success-toast"><?php echo $success_message; ?></div>
<?php endif; ?>
 
<div class="filter-bar">
    <input type="text" id="search-input" placeholder="🔍 Rechercher un produit..." oninput="filterProducts()">
</div>
 
<div class="product-grid" id="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card" data-id="<?php echo $product['id']; ?>" data-name="<?php echo strtolower(htmlspecialchars($product['name'])); ?>">
 
            <div class="product-image-wrap">
                <button class="favorite-btn" aria-label="Ajouter aux favoris">♡</button>
                <a href="produit.php?id=<?php echo $product['id']; ?>">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='image.php?id=<?php echo $product['id']; ?>'" />
                </a>
            </div>
 
            <div class="product-body">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <p class="product-price">€<?php echo number_format($product['price'], 2); ?></p>
                <div class="product-actions">
                    <a href="produit.php?id=<?php echo $product['id']; ?>" class="btn-view">Voir</a>
                    <form method="post" style="flex:1; display:flex;">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>" />
                        <button type="submit" name="add_to_cart" class="btn-cart">+ Panier</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
 
<?php include 'footer.php'; ?>
 
<script>
    // Favoris
    const FAV_KEY = 'glowup_favorites';
    const getFavs = () => JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
    const saveFavs = f => localStorage.setItem(FAV_KEY, JSON.stringify(f));
 
    function updateFavButtons() {
        const favs = getFavs();
        document.querySelectorAll('.product-card').forEach(card => {
            const id = card.dataset.id;
            const btn = card.querySelector('.favorite-btn');
            const isFav = favs.includes(id);
            btn.textContent = isFav ? '❤️' : '♡';
            btn.classList.toggle('favorited', isFav);
            btn.setAttribute('aria-label', isFav ? 'Retirer des favoris' : 'Ajouter aux favoris');
        });
    }
 
    document.querySelectorAll('.favorite-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            const id = e.currentTarget.closest('.product-card').dataset.id;
            let favs = getFavs();
            favs = favs.includes(id) ? favs.filter(f => f !== id) : [...favs, id];
            saveFavs(favs);
            updateFavButtons();
            // Update navbar badge
            const badge = document.getElementById('fav-badge');
            if (badge) {
                badge.textContent = favs.length;
                badge.style.display = favs.length > 0 ? 'flex' : 'none';
            }
        });
    });
 
    updateFavButtons();
 
    // Search
    function filterProducts() {
        const query = document.getElementById('search-input').value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display = card.dataset.name.includes(query) ? '' : 'none';
        });
    }
 
    // Auto-hide toast
    const toast = document.querySelector('.success-toast');
    if (toast) setTimeout(() => toast.style.opacity = '0', 3000);
</script>
 
</body>
</html>