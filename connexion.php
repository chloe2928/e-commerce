<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    include 'bdd.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
//
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'accueil.php';
                header("Location: $redirect");
                exit();
            } else {
                $error = "Mot de passe incorrect.";
            }
        } else {
            $error = "Email non trouvé.";
        }
    } catch (PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Glow Up By Chloé</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(160deg, #fff0f5 0%, #ffe6f0 50%, #ffd4e4 100%);
            min-height: 100vh;
            color: #3a3a3a;
        }

        .auth-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 72px);
            padding: 40px 20px;
        }

        .auth-card {
            background: white;
            border-radius: 24px;
            padding: 48px 44px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(204,51,102,0.12);
            border: 1px solid #ffe0ec;
        }

        .auth-icon {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 8px;
        }

        .auth-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #1a1a2e;
            text-align: center;
            margin-bottom: 6px;
        }

        .auth-subtitle {
            text-align: center;
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #ffe0ec;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            background: #fff9fb;
            color: #333;
            transition: border-color 0.2s;
            outline: none;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #cc3366;
            background: white;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(204,51,102,0.3);
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(204,51,102,0.4);
        }

        .auth-links {
            margin-top: 24px;
            text-align: center;
        }

        .auth-links p {
            font-size: 0.88rem;
            color: #999;
            margin-bottom: 8px;
        }

        .auth-links a {
            color: #cc3366;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .error-box {
            background: #fff0f4;
            color: #c0155a;
            border: 1px solid #ffc0d0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-icon">💄</div>
            <h2>Bon retour !</h2>
            <p class="auth-subtitle">Connectez-vous à votre compte</p>

            <?php if (!empty($error)) : ?>
                <div class="error-box">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" required placeholder="vous@exemple.com">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn-submit">Se connecter →</button>
            </form>

            <div class="auth-links">
                <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
                <p>Mot de passe oublié ? <a href="reinitialisation_mot_de_passe.php">Réinitialiser</a></p>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>