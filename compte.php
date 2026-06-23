<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: connexion.php");
    exit();
}

include 'bdd.php';

$error = "";
$success = "";
$user = [];
$orders = [];

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 🔹 Infos utilisateur
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute([
        ':username' => $_SESSION['username']
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 🔹 Historique commandes (SANS address)
    $stmtOrders = $conn->prepare("
        SELECT o.id, o.order_date, o.payment_method, o.status,
               GROUP_CONCAT(p.name SEPARATOR ', ') as products,
               SUM(oi.quantity * oi.price) as total
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = :user_id
        GROUP BY o.id
        ORDER BY o.order_date DESC
    ");

    $stmtOrders->execute([
        ':user_id' => $user['id']
    ]);

    $orders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Erreur : " . $e->getMessage();
}


// 🔹 Mise à jour email uniquement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_info'])) {

    $newEmail = htmlspecialchars(trim($_POST['email']));

    try {
        $stmt = $conn->prepare("UPDATE users SET email = :email WHERE id = :id");

        $stmt->execute([
            ':email' => $newEmail,
            ':id' => $user['id']
        ]);

        $success = "Vos informations ont été mises à jour avec succès !";

        // refresh user
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $user['id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $error = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte | Glow Up By Chloé</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(160deg, #fff0f5 0%, #ffe6f0 50%, #ffd4e4 100%);
            min-height: 100vh;
            color: #3a3a3a;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.2rem;
            color: #1a1a2e;
        }

        .account-section {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(204,51,102,0.08);
            margin-bottom: 40px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: #cc3366;
            font-size: 1.6rem;
            margin-bottom: 20px;
            border-bottom: 1px solid #ffe0ec;
            padding-bottom: 8px;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #555;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #ffe0ec;
            background: #fff9fb;
            font-size: 0.95rem;
        }

        input:focus {
            border-color: #cc3366;
            background: white;
            outline: none;
        }

        .btn-update {
            background: linear-gradient(135deg, #ff6681, #cc3366);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
        }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e8f5e8;
            color: #2e8b57;
        }

        .alert-error {
            background: #fff0f4;
            color: #c0155a;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table th,
        .orders-table td {
            padding: 12px;
            border-bottom: 1px solid #ffe0ec;
        }

        .orders-table th {
            background: #fff0f5;
            color: #cc3366;
        }

        .status-delivered { color: #2e8b57; font-weight: 600; }
        .status-pending { color: #cc3366; font-weight: 600; }
        .status-processing { color: #d97706; font-weight: 600; }
        .status-shipped { color: #2563eb; font-weight: 600; }
        .status-cancelled { color: #999; font-weight: 600; text-decoration: line-through; }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <h1>Mon Compte</h1>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">✅ <?= $success ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['commande']) && $_GET['commande'] === 'success'): ?>
        <div class="alert alert-success">✅ Votre commande a bien été enregistrée ! Retrouvez-la ci-dessous.</div>
    <?php endif; ?>

    <!-- INFOS -->
    <div class="account-section">
        <h2 class="section-title">Mes Informations</h2>

        <form method="POST">
            <input type="hidden" name="update_info" value="1">

            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <button class="btn-update">Mettre à jour</button>
        </form>
    </div>

    <!-- COMMANDES -->
    <div class="account-section">
        <h2 class="section-title">Mes Commandes</h2>

        <?php if (!$orders): ?>
            <p>Aucune commande.</p>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Produits</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= date('d/m/Y', strtotime($order['order_date'])) ?></td>
                        <td><?= htmlspecialchars($order['products']) ?></td>
                        <td><?= number_format($order['total'], 2) ?> €</td>
                        <td class="status-<?= strtolower($order['status']) ?>">
                            <?php
                                $statusLabels = [
                                    'pending' => 'En attente',
                                    'delivered' => 'Livrée',
                                    'shipped' => 'Expédiée',
                                    'cancelled' => 'Annulée',
                                    'processing' => 'En cours de traitement'
                                ];
                                $statusKey = strtolower($order['status']);
                                echo $statusLabels[$statusKey] ?? ucfirst($order['status']);
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>