<?php
include 'bdd.php';

if (!isset($_GET['id'])) {
    http_response_code(404);
    exit('Image non trouvée');
}

$id = (int)$_GET['id'];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupère la photo en BLOB
    $stmt = $pdo->prepare("SELECT photos FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($image && $image['photos']) {
        header("Content-Type: image/jpg"); // adapte selon le format réel si besoin
        echo $image['photos'];
        exit;
    } else {
        http_response_code(404);
        echo "Image non trouvée";
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo "Erreur serveur";
}