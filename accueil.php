<?php
session_start();
 
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: connexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Up By Chloé | Accueil</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
 
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff9fb;
            color: #3a3a3a;
        }
 
        /* ── HERO ── */
        .hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, #fff0f5 0%, #ffd4e4 60%, #ffb3cc 100%);
        }
 
        /* Cercles décoratifs */
        .hero-circle-1 {
            position: absolute;
            width: 700px; height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,182,203,0.45) 0%, transparent 70%);
            top: -200px; right: -150px;
            pointer-events: none;
        }
 
        .hero-circle-2 {
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,120,160,0.2) 0%, transparent 70%);
            bottom: -100px; left: -80px;
            pointer-events: none;
        }
 
        .hero-inner {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 60px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 60px;
            width: 100%;
        }
 
        /* Texte gauche */
        .hero-text {}
 
        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(204,51,102,0.1);
            color: #cc3366;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 30px;
            border: 1px solid rgba(204,51,102,0.2);
            margin-bottom: 28px;
        }
 
        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.4rem, 4vw, 3.6rem);
            color: #1a1a2e;
            line-height: 1.18;
            margin-bottom: 22px;
        }
 
        .hero-text h1 em {
            color: #cc3366;
            font-style: italic;
        }
 
        .hero-text p {
            font-size: 1.05rem;
            color: #777;
            line-height: 1.75;
            margin-bottom: 40px;
            max-width: 420px;
        }
 
        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
 
        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            padding: 15px 34px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 8px 24px rgba(204,51,102,0.35);
            transition: all 0.3s ease;
        }
 
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(204,51,102,0.45);
        }
 
        .btn-outline {
            display: inline-block;
            background: white;
            color: #cc3366;
            padding: 15px 34px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            border: 2px solid #ffc0cb;
            transition: all 0.3s ease;
        }
 
        .btn-outline:hover {
            border-color: #cc3366;
            background: #fff5f8;
            transform: translateY(-3px);
        }
 
        /* Badges chiffres */
        .hero-stats {
            display: flex;
            gap: 28px;
            margin-top: 44px;
        }
 
        .stat {
            text-align: center;
        }
 
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #cc3366;
            font-weight: 600;
            line-height: 1;
        }
 
        .stat-label {
            font-size: 0.78rem;
            color: #aaa;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
 
        /* Image droite */
        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
        }
 
        .hero-img-frame {
            position: relative;
            width: 100%;
            max-width: 460px;
        }
 
        .hero-img-blob {
            position: absolute;
            inset: -20px;
            background: linear-gradient(135deg, #ffc0cb 0%, #ff8fab 100%);
            border-radius: 60% 40% 70% 30% / 50% 60% 40% 50%;
            opacity: 0.3;
            animation: blobAnim 8s ease-in-out infinite;
        }
 
        @keyframes blobAnim {
            0%, 100% { border-radius: 60% 40% 70% 30% / 50% 60% 40% 50%; }
            50% { border-radius: 40% 60% 30% 70% / 60% 40% 60% 40%; }
        }
 
        .hero-img-card {
            position: relative;
            background: white;
            border-radius: 28px;
            padding: 20px;
            box-shadow: 0 24px 60px rgba(204,51,102,0.15);
            overflow: hidden;
        }
 
        .hero-img-card img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 18px;
            display: block;
        }
 
        /* Si pas d'image, placeholder joli */
        .hero-placeholder {
            width: 100%;
            height: 380px;
            border-radius: 18px;
            background: linear-gradient(160deg, #ffd4e4, #ffb3cc);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
 
        .hero-placeholder span {
            font-size: 4rem;
        }
 
        .hero-placeholder p {
            font-family: 'Playfair Display', serif;
            color: #cc3366;
            font-size: 1.1rem;
        }
 
        /* Floating badge sur l'image */
        .badge-float {
            position: absolute;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            border-radius: 50px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            white-space: nowrap;
            font-size: 0.85rem;
            font-weight: 600;
            color: #1a1a2e;
        }
 
        .badge-float-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
        }
 
        /* ── FEATURES ── */
        .features {
            padding: 90px 60px;
            max-width: 1200px;
            margin: 0 auto;
        }
 
        .section-label {
            text-align: center;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #cc3366;
            font-weight: 600;
            margin-bottom: 14px;
        }
 
        .section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #1a1a2e;
            margin-bottom: 55px;
        }
 
        .section-title span { color: #cc3366; }
 
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
 
        .feature-card {
            background: white;
            border: 1px solid #ffe0ec;
            border-radius: 20px;
            padding: 32px 24px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
 
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(204,51,102,0.1);
        }
 
        .feature-icon {
            font-size: 2.2rem;
            margin-bottom: 16px;
            display: block;
        }
 
        .feature-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
 
        .feature-card p {
            font-size: 0.85rem;
            color: #999;
            line-height: 1.65;
        }
 
        /* ── BANNER CTA ── */
        .cta-banner {
            margin: 0 40px 80px;
            background: linear-gradient(135deg, #cc3366 0%, #ff6681 100%);
            border-radius: 28px;
            padding: 64px 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            overflow: hidden;
            position: relative;
        }
 
        .cta-banner::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            top: -100px; right: -100px;
        }
 
        .cta-text {
            position: relative;
            z-index: 1;
        }

        .cta-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: white;
            margin-bottom: 10px;
        }
 
        .cta-text p {
            color: rgba(255,255,255,0.85);
            font-size: 1rem;
        }
 
        .btn-white {
            position: relative;
            z-index: 1;
            display: inline-block;
            background: white;
            color: #cc3366;
            padding: 15px 36px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            white-space: nowrap;
            transition: all 0.3s;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            flex-shrink: 0;
        }
 
        .btn-white:hover {
            background: #fff5f8;
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(0,0,0,0.18);
        }
 
        @media (max-width: 992px) {
            .hero-inner { grid-template-columns: 1fr; padding: 60px 30px; text-align: center; }
            .hero-text p { max-width: 100%; }
            .hero-buttons { justify-content: center; }
            .hero-stats { justify-content: center; }
            .hero-visual { display: none; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .cta-banner { flex-direction: column; text-align: center; margin: 0 20px 60px; }
            .features { padding: 60px 30px; }
        }
 
        @media (max-width: 600px) {
            .features-grid { grid-template-columns: 1fr; }
            .hero-inner { padding: 50px 20px; }
        }
    </style>
</head>
<body>
 
<?php include 'navbar.php'; ?>
 
<!-- HERO -->
<section class="hero">
    <div class="hero-circle-1"></div>
    <div class="hero-circle-2"></div>
    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-tag">✨ Beauté & Bien-être</div>
            <h1>Révèle ta <em>beauté<br>naturelle</em> avec soin</h1>
            <p>Découvrez notre sélection de produits beauté soigneusement choisis pour sublimer ta routine quotidienne et te faire rayonner.</p>
            <div class="hero-buttons">
                <a href="index.php" class="btn-primary">Explorer la boutique</a>
                <a href="inscription.php" class="btn-outline">Créer un compte</a>
            </div>
 
        </div>
 
        <div class="hero-visual">
            <div class="hero-img-frame">
                <div class="hero-img-blob"></div>
                <div class="hero-img-card">
                    <!-- Utilise l'image d'accueil si elle existe, sinon placeholder -->
                    <?php if (file_exists('image.accueil3.jpg')): ?>
                        <img src="image.accueil3.jpg" alt="Glow Up By Chloé">
                    <?php else: ?>
                        <div class="hero-placeholder">
                            <span>💄</span>
                            <p>Glow Up By Chloé</p>
                        </div>
                    <?php endif; ?>
 
                </div>
            </div>
        </div>
    </div>
</section>
 
<!-- FEATURES -->
<section class="features">
    <p class="section-label">Pourquoi nous choisir</p>
    <h2 class="section-title">Le meilleur de la <span>beauté</span></h2>
    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon">🌸</span>
            <h3>Soins Premium</h3>
            <p>Des produits testés et approuvés, sélectionnés pour leur qualité et leur efficacité.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">❤️</span>
            <h3>Favoris & Panier</h3>
            <p>Sauvegardez vos coups de cœur et gérez votre panier facilement depuis la navbar.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">🚚</span>
            <h3>Livraison Rapide</h3>
            <p>Recevez vos commandes en 24 à 48h, directement à votre porte.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">💫</span>
            <h3>Qualité Garantie</h3>
            <p>Satisfait ou remboursé sous 30 jours. Votre confiance est notre priorité.</p>
        </div>
    </div>
</section>
 
<!-- CTA BANNER -->
<div class="cta-banner">
    <div class="cta-text">
        <h2>Prête à briller ? ✨</h2>
        <p>Rejoins des milliers de clientes qui font confiance à Glow Up By Chloé.</p>
    </div>
    <a href="index.php" class="btn-white">Voir la boutique →</a>
</div>
 
<?php include 'footer.php'; ?>
 
</body>
</html>