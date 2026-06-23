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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mes Favoris | Glow Up</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    h1 {
      text-align: center;
      color: #cc3366;
      margin: 30px 0;
    }

    .product-list {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      padding: 30px;
    }

    .product-item {
      background-color: white;
      border: 1px solid #ffe0ec;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      padding: 20px;
      width: 260px;
      text-align: center;
      transition: transform 0.3s ease;
      position: relative;
    }

    .product-item:hover {
      transform: translateY(-5px);
    }

    .image_produit {
      width: 100%;
      height: 200px;
      object-fit: contain;
      border-radius: 8px;
      margin-bottom: 10px;
      background-color: #fdf1f5;
    }

    .product-item h2 {
      color: #b02c5e;
      font-size: 1.2em;
      margin: 10px 0;
    }

    .product-item p {
      font-size: 1em;
      color: #555;
    }

    .product-item button {
      background-color: #ff6681;
      border: none;
      padding: 10px 20px;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      margin-top: 10px;
    }

    .product-item button:hover {
      background-color: #e04360;
    }

    .favorite-btn {
      position: absolute;
      top: 12px;
      right: 12px;
      background: transparent;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #ff4d6d;
    }

    .empty-message {
      text-align: center;
      font-size: 1.2em;
      color: #999;
      margin-top: 40px;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
      display: block;
      font-weight: bold;
      color: #cc3366;
      text-decoration: none;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>💖 Mes Favoris</h1>

<div id="favorites-container" class="product-list"></div>
<p class="empty-message" id="empty-message">Aucun produit en favori pour le moment.</p>

<a href="index.php" class="back-link">← Retour à la boutique</a>

<?php include 'footer.php'; ?>

<script>
  const favoritesKey = 'glowup_favorites';
  const allProducts = <?php echo json_encode($products); ?>;
  const favorites = JSON.parse(localStorage.getItem(favoritesKey)) || [];
  const container = document.getElementById('favorites-container');
  const emptyMessage = document.getElementById('empty-message');

  if (favorites.length === 0) {
    emptyMessage.style.display = 'block';
  } else {
    emptyMessage.style.display = 'none';
    const filtered = allProducts.filter(product => favorites.includes(product.id.toString()));
    filtered.forEach(product => {
      const item = document.createElement('div');
      item.classList.add('product-item');
      item.innerHTML = `
        <button class="favorite-btn" onclick="removeFromFavorites('${product.id}')">❤️</button>
        <img src="${product.image}" alt="${product.name}" class="image_produit">
        <h2>${product.name}</h2>
        <p>Prix : €${parseFloat(product.price).toFixed(2)}</p>
        <form method="post" action="index.php">
          <input type="hidden" name="product_id" value="${product.id}">
          <button type="submit" name="add_to_cart">Ajouter au panier</button>
        </form>
      `;
      container.appendChild(item);
    });
  }

  function removeFromFavorites(id) {
    let favs = JSON.parse(localStorage.getItem(favoritesKey)) || [];
    favs = favs.filter(favId => favId !== id);
    localStorage.setItem(favoritesKey, JSON.stringify(favs));
    location.reload();
  }
</script>

</body>
</html>