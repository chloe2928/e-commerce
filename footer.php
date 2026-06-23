<style>
    .footer {
        background: #1a1a2e;
        color: #ccc;
        padding: 50px 40px 24px;
        font-family: 'DM Sans', sans-serif;
        margin-top: 60px;
    }
 
    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 40px;
        max-width: 1100px;
        margin: 0 auto 40px;
    }
 
    .footer-brand .brand-name {
        font-size: 1.15rem;
        font-weight: 700;
        color: #ffc0cb;
    }
 
    .footer-brand p {
        font-size: 0.88rem;
        line-height: 1.7;
        color: #888;
        margin-top: 10px;
        max-width: 280px;
    }
 
    .footer-col h4 {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #ffc0cb;
        margin-bottom: 14px;
        font-weight: 600;
    }
 
    .footer-col ul { list-style: none; }
 
    .footer-col ul li { margin-bottom: 10px; }
 
    .footer-col ul li a {
        color: #888;
        text-decoration: none;
        font-size: 0.88rem;
        transition: color 0.2s;
    }
 
    .footer-col ul li a:hover { color: #ffc0cb; }
 
    .footer-bottom {
        border-top: 1px solid #2d2d4a;
        padding-top: 20px;
        text-align: center;
        font-size: 0.8rem;
        color: #555;
        max-width: 1100px;
        margin: 0 auto;
    }
 
    @media (max-width: 768px) {
        .footer-grid { grid-template-columns: 1fr; gap: 28px; }
        .footer { padding: 40px 20px 20px; }
    }
</style>
 
<footer class="footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <span class="brand-name">✨ Glow Up By Chloé</span>
            <p>Votre boutique beauté et bien-être en ligne. Des produits soigneusement sélectionnés pour sublimer votre quotidien.</p>
        </div>
        <div class="footer-col">
            <h4>Navigation</h4>
            <ul>
                <li><a href="accueil.php">Accueil</a></li>
                <li><a href="index.php">Produits</a></li>
                <li><a href="favoris.php">Mes favoris</a></li>
                <li><a href="panier.php">Mon panier</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Aide</h4>
            <ul>
                <li><a href="connexion.php">Connexion</a></li>
                <li><a href="inscription.php">Inscription</a></li>
                <li><a href="">Confidentialité</a></li>
                <li><a href="terms.php">CGU</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Glow Up By Chloé — Tous droits réservés.</p>
    </div>
</footer>