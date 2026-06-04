<?php
session_start();
require_once 'connexionDB.php';
require_once 'commande.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$db = connecttobd();
$commandeModel = new Commande($db);

if (method_exists($commandeModel, 'getAllCommandes')) {
    $liste_commandes = $commandeModel->getAllCommandes();
} else {
    $sql = "SELECT c.id, c.created_at, c.total, u.nom FROM commandes c LEFT JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $liste_commandes = $stmt; // PDOStatement
}

if (method_exists($commandeModel, 'getChiffreAffaire')) {
    $total_ca = $commandeModel->getChiffreAffaire();
} else {
    $sql = "SELECT COALESCE(SUM(total),0) as total_ca FROM commandes";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_ca = $row ? $row['total_ca'] : 0;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Commandes - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 2px solid #f4b41a; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #333; color: white; }
        .ca-box { background: #e8f5e9; padding: 15px; border-left: 5px solid #2e7d32; margin-bottom: 20px; font-size: 1.2em; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <a href="Admin_dashboard_controleur.php" class="btn-back">← Retour au Dashboard</a>
        
        <h1>📦 Historique des Commandes</h1>

        <div class="ca-box">
            <strong>💰 Chiffre d'Affaires Total : <?= number_format($total_ca, 2) ?> DH</strong>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID Commande</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Total Payé</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($c = $liste_commandes->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td>#<?= $c['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></td>
                    <td><?= htmlspecialchars($c['nom']) ?></td>
                    <td><strong><?= $c['total'] ?> DH</strong></td>
                    <td>
                        <a href="admin_details_commande.php?id=<?= $c['id'] ?>" style="color: #007bff;">Voir articles</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>