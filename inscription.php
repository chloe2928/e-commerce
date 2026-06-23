<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $confirmPassword = htmlspecialchars(trim($_POST['confirm-password']));

    if ($password !== $confirmPassword) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[!@#$%^&*(),.?":{}|<>_\-+=]/', $password)) {
        $error = "Le mot de passe doit contenir au moins 8 caractères, une majuscule et un caractère spécial.";
    } else {
        include 'bdd.php';

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $error = "Cet email est déjà utilisé.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashedPassword);

                if ($stmt->execute()) {
                    header("Location: connexion.php");
                    exit();
                } else {
                    $error = "Une erreur est survenue lors de l'inscription.";
                }
            }
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }

        $conn = null;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Glow Up by Chloé</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- si tu veux réutiliser -->
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff0f5;
        }

        .signup-container {
            max-width: 500px;
            margin: 60px auto;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(255, 192, 203, 0.4);
        }

        h2 {
            text-align: center;
            color: #d63384;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 15px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 12px;
            border: none;
            background-color: #ff69b4;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #e754a0;
        }

        .register-link {
            margin-top: 15px;
            text-align: center;
            color: #d63384;
        }

        #error-msg {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="signup-container">
    <h2>Créer un compte</h2>

    <?php if (!empty($error)): ?>
        <p id="error-msg"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateForm();">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" required>

        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
        <small id="password-hint" style="display:block; margin-top:4px; color:#888; font-size:0.8em;">
            Au moins 8 caractères, une majuscule et un caractère spécial (!@#$%...)
        </small>

        <label for="confirm-password">Confirmer le mot de passe</label>
        <input type="password" id="confirm-password" name="confirm-password" required>

        <input type="submit" value="S'inscrire">
    </form>

    <p class="register-link">Déjà un compte ? <a href="connexion.php">Connectez-vous ici</a></p>
</div>

<script>
    function validateForm() {
        const pass = document.getElementById('password').value;
        const confirm = document.getElementById('confirm-password').value;
        const errorMsg = document.getElementById('error-msg');

        const hasMinLength = pass.length >= 8;
        const hasUppercase = /[A-Z]/.test(pass);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>_\-+=]/.test(pass);

        if (!hasMinLength || !hasUppercase || !hasSpecialChar) {
            errorMsg.textContent = "Le mot de passe doit contenir au moins 8 caractères, une majuscule et un caractère spécial.";
            return false;
        }

        if (pass !== confirm) {
            errorMsg.textContent = "Les mots de passe ne correspondent pas.";
            return false;
        }
        return true;
    }
</script>

<?php include 'footer.php'; ?>

</body>
</html>