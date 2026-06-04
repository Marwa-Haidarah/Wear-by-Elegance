<?php
session_start();
require_once 'connexionDB.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_controleur.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: admin_commandes_controleur.php');
    exit();
}

$id_commande = $_GET['id'];
$db = connecttobd();

try {
    $sql_info = "SELECT c.*, u.nom as client_nom, u.email 
                 FROM commande c 
                 JOIN users u ON c.user_id = u.id 
                 WHERE c.id = :id";
    $stmt_info = $db->prepare($sql_info);
    $stmt_info->execute([':id' => $id_commande]);
    $commande = $stmt_info->fetch(PDO::FETCH_ASSOC);

    if (!$commande) {
        die("Commande introuvable.");
    }

    $sql_details = "SELECT dc.*, p.nom as produit_nom, p.image 
                    FROM details_commande dc 
                    JOIN produits p ON dc.produit_id = p.id 
                    WHERE dc.commande_id = :id";
    $stmt_details = $db->prepare($sql_details);
    $stmt_details->execute([':id' => $id_commande]);
    $articles = $stmt_details->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails Commande #<?= $id_commande ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 900px; margin: auto; }
        h1, h2 { color: #333; border-bottom: 2px solid #f4b41a; padding-bottom: 10px; }
        .info-client { background: #fff3e0; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #333; color: white; }
        .img-produit { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .total-final { font-size: 1.4em; text-align: right; color: #b22222; margin-top: 20px; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_commandes_controleur.php" class="btn-back">← Retour à l'historique</a>

    <h1>Détails de la Commande #<?= $commande['id'] ?></h1>
    
    <div class="info-client">
        <p><strong>Client :</strong> <?= htmlspecialchars($commande['client_nom']) ?> (<?= htmlspecialchars($commande['email']) ?>)</p>
        <p><strong>Date :</strong> <?= date('d/m/Y H:i', strtotime($commande['created_at'])) ?></p>
        <p><strong>Statut :</strong> <?= htmlspecialchars($commande['statut']) ?></p>
        <p><strong>Adresse de livraison :</strong> <?= htmlspecialchars($commande['adresse_livraison']) ?></p>
    </div>

    <h2>Articles commandés</h2>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Produit</th>
                <th>Prix Unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $art): ?>
            <tr>
                <td><img src="images/<?= htmlspecialchars($art['image']) ?>" class="img-produit"></td>
                <td><?= htmlspecialchars($art['produit_nom']) ?></td>
                <td><?= $art['prix_unitaire'] ?> DH</td>
                <td><?= $art['quantite'] ?></td>
                <td><?= $art['prix_unitaire'] * $art['quantite'] ?> DH</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-final">
        <strong>TOTAL PAYÉ : <?= number_format($commande['total'], 2) ?> DH</strong>
    </div>
</div>

</body>
</html>