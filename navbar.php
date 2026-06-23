<?php if (session_status() == PHP_SESSION_NONE) session_start(); ?>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
 
    body { font-family: 'DM Sans', sans-serif; }
 
    .navbar {
        background: #fff;
        border-bottom: 2px solid #ffe0ec;
        padding: 0 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 72px;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 20px rgba(204,51,102,0.07);
    }
 
    .navbar-logo a {
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
    }
 
    .navbar-logo img {
        height: 46px;
        width: auto;
        border-radius: 10px;
    }
 
    .navbar-logo span {
        font-family: 'Playfair Display', serif;
        font-size: 1.2rem;
        color: #cc3366;
    }
 
    .navbar-links {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }
 
    .navbar-links li a {
        text-decoration: none;
        color: #555;
        font-size: 0.9rem;
        font-weight: 500;
        padding: 8px 14px;
        border-radius: 30px;
        transition: all 0.2s;
        white-space: nowrap;
    }
 
    .navbar-links li a:hover {
        background: #fff0f4;
        color: #cc3366;
    }
 
    .navbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
 
    .nav-icon-btn {
        position: relative;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #fff5f8;
        border: 1.5px solid #ffd4e4;
        font-size: 1.1rem;
        transition: all 0.2s;
    }
 
    .nav-icon-btn:hover {
        background: #ffe0ec;
        border-color: #cc3366;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(204,51,102,0.15);
    }
 
    .nav-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #cc3366;
        color: white;
        font-size: 0.6rem;
        font-weight: 700;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
 
    .nav-btn-primary {
        text-decoration: none;
        background: linear-gradient(135deg, #ff6681, #cc3366);
        color: white;
        font-size: 0.88rem;
        font-weight: 600;
        padding: 9px 20px;
        border-radius: 30px;
        transition: all 0.2s;
        box-shadow: 0 3px 10px rgba(204,51,102,0.25);
    }
 
    .nav-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(204,51,102,0.35);
    }
 
    .nav-btn-secondary {
        text-decoration: none;
        color: #cc3366;
        font-size: 0.88rem;
        font-weight: 600;
        padding: 9px 20px;
        border-radius: 30px;
        border: 1.5px solid #ffc0cb;
        transition: all 0.2s;
    }
 
    .nav-btn-secondary:hover {
        background: #fff0f4;
        border-color: #cc3366;
    }
 
    .nav-logout-btn {
        background: linear-gradient(135deg, #ff6681, #cc3366);
        color: white;
        border: none;
        padding: 9px 20px;
        border-radius: 30px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(204,51,102,0.25);
        transition: all 0.2s;
    }
 
    .nav-logout-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(204,51,102,0.35);
    }
 
    @media (max-width: 900px) {
        .navbar-links { display: none; }
        .navbar { padding: 0 20px; }
        .navbar-logo span { font-size: 1rem; }
    }
</style>
 
<nav class="navbar">
    <div class="navbar-logo">
        <a href="accueil.php">
            <img src="logo.jpg" alt="Glow Up by Chloé">
            <span>Glow Up By Chloé</span>
        </a>
    </div>
 
    <ul class="navbar-links">
        <li><a href="accueil.php">Accueil</a></li>
        <li><a href="index.php">Produits</a></li>
        <?php if (isset($_SESSION['username'])): ?>
            <li><a href="compte.php">Mon compte</a></li>
        <?php endif; ?>
    </ul>
 
    <div class="navbar-actions">
        <a href="favoris.php" class="nav-icon-btn" title="Mes favoris">
            ❤️
            <span class="nav-badge" id="fav-badge" style="display:none;"></span>
        </a>
        <a href="panier.php" class="nav-icon-btn" title="Mon panier">
            🛒
            <?php $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
            <?php if ($cartCount > 0): ?>
                <span class="nav-badge"><?php echo $cartCount; ?></span>
            <?php endif; ?>
        </a>
        <?php if (!isset($_SESSION['username'])): ?>
            <a href="connexion.php" class="nav-btn-secondary">Connexion</a>
            <a href="inscription.php" class="nav-btn-primary">S'inscrire</a>
        <?php else: ?>
            <form method="POST" action="accueil.php" style="margin:0;">
                <button type="submit" name="logout" class="nav-logout-btn">Déconnexion</button>
            </form>
        <?php endif; ?>
    </div>
</nav>
 
<script>
    (function() {
        const favs = JSON.parse(localStorage.getItem('glowup_favorites') || '[]');
        const badge = document.getElementById('fav-badge');
        if (badge && favs.length > 0) {
            badge.textContent = favs.length;
            badge.style.display = 'flex';
        }
    })();
</script>