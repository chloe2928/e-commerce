<?php
session_start();
include 'bdd.php';

$error = "";
$success = "";
$step = "email"; // étape 1 : email, étape 2 : nouveau mot de passe
$verified_email = "";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $error = "Erreur de connexion à la base de données.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ÉTAPE 1 : vérification de l'email
    if (isset($_POST['check_email'])) {
        $email = htmlspecialchars(trim($_POST['email']));

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $step = "password";
            $verified_email = $email;
        } else {
            $error = "Aucun compte n'est associé à cette adresse email.";
        }
    }

    // ÉTAPE 2 : mise à jour du mot de passe
    if (isset($_POST['reset_password'])) {
        $email = htmlspecialchars(trim($_POST['email']));
        $password = htmlspecialchars(trim($_POST['password']));
        $confirmPassword = htmlspecialchars(trim($_POST['confirm-password']));

        if ($password !== $confirmPassword) {
            $error = "Les mots de passe ne correspondent pas.";
            $step = "password";
            $verified_email = $email;
        } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[!@#$%^&*(),.?":{}|<>_\-+=]/', $password)) {
            $error = "Le mot de passe doit contenir au moins 8 caractères, une majuscule et un caractère spécial.";
            $step = "password";
            $verified_email = $email;
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET password = :password WHERE email = :email");
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':email', $email);

            if ($stmt->execute()) {
                $success = "Votre mot de passe a été réinitialisé avec succès !";
                $step = "done";
            } else {
                $error = "Une erreur est survenue. Veuillez réessayer.";
                $step = "password";
                $verified_email = $email;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe | Glow Up By Chloé</title>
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

        .success-box {
            background: #e8f5e8;
            color: #2e8b57;
            border: 1px solid #b2e8c0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-note {
            background: #fff5f8;
            color: #888;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.78rem;
            margin-top: 18px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-icon">🔑</div>
            <h2>Mot de passe oublié ?</h2>
            <p class="auth-subtitle">
                <?php if ($step === 'email'): ?>
                    Entre ton email pour réinitialiser ton mot de passe
                <?php elseif ($step === 'password'): ?>
                    Choisis ton nouveau mot de passe
                <?php else: ?>
                    C'est fait !
                <?php endif; ?>
            </p>

            <?php if (!empty($error)): ?>
                <div class="error-box">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($step === 'email'): ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input type="email" id="email" name="email" required placeholder="vous@exemple.com">
                    </div>
                    <button type="submit" name="check_email" class="btn-submit">Continuer →</button>
                </form>

                <div class="info-note">
                    💡 Pas d'email envoyé : tu pourras définir ton nouveau mot de passe directement après vérification de ton adresse.
                </div>

            <?php elseif ($step === 'password'): ?>

                <form method="POST" onsubmit="return validateResetForm();">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($verified_email); ?>">

                    <div class="form-group">
                        <label for="password">Nouveau mot de passe</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••">
                        <small style="display:block; margin-top:6px; color:#999; font-size:0.78rem;">
                            Au moins 8 caractères, une majuscule et un caractère spécial (!@#$%...)
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirmer le mot de passe</label>
                        <input type="password" id="confirm-password" name="confirm-password" required placeholder="••••••••">
                    </div>

                    <button type="submit" name="reset_password" class="btn-submit">Réinitialiser le mot de passe</button>
                </form>

                <script>
                    function validateResetForm() {
                        const pass = document.getElementById('password').value;
                        const confirm = document.getElementById('confirm-password').value;

                        const hasMinLength = pass.length >= 8;
                        const hasUppercase = /[A-Z]/.test(pass);
                        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>_\-+=]/.test(pass);

                        if (!hasMinLength || !hasUppercase || !hasSpecialChar) {
                            alert("Le mot de passe doit contenir au moins 8 caractères, une majuscule et un caractère spécial.");
                            return false;
                        }

                        if (pass !== confirm) {
                            alert("Les mots de passe ne correspondent pas.");
                            return false;
                        }
                        return true;
                    }
                </script>

            <?php else: ?>

                <div class="success-box">✅ <?php echo $success; ?></div>
                <a href="connexion.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none; line-height: 1.2;">Se connecter →</a>

            <?php endif; ?>

            <div class="auth-links">
                <p>Tu te souviens de ton mot de passe ? <a href="connexion.php">Se connecter</a></p>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>