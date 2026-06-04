<?php
require_once 'connexionDB.php';

function getReviews($db, $produit_id) {
    $stmt = $db->prepare("
        SELECT r.*, u.nom as user_nom
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        WHERE r.produit_id = :produit_id
        ORDER BY r.date_creation DESC
    ");
    $stmt->execute([':produit_id' => $produit_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAverage($db, $produit_id) {
    $stmt = $db->prepare("
        SELECT ROUND(AVG(note), 1) as moyenne, COUNT(*) as total
        FROM reviews WHERE produit_id = :produit_id
    ");
    $stmt->execute([':produit_id' => $produit_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ajouterReview($db, $produit_id, $user_id, $note, $commentaire) {
    // Vérifier doublon
    $stmt = $db->prepare("
        SELECT COUNT(*) FROM reviews
        WHERE produit_id = :produit_id AND user_id = :user_id
    ");
    $stmt->execute([':produit_id' => $produit_id, ':user_id' => $user_id]);
    if ($stmt->fetchColumn() > 0) {
        return ['error' => 'Vous avez déjà laissé un avis !'];
    }

    $stmt = $db->prepare("
        INSERT INTO reviews (produit_id, user_id, note, commentaire)
        VALUES (:produit_id, :user_id, :note, :commentaire)
    ");
    $stmt->execute([
        ':produit_id'   => $produit_id,
        ':user_id'      => $user_id,
        ':note'         => $note,
        ':commentaire'  => htmlspecialchars(trim($commentaire))
    ]);
    return ['success' => 'Avis ajouté !'];
}

function supprimerReview($db, $review_id, $user_id) {
    $stmt = $db->prepare("
        DELETE FROM reviews WHERE id = :id AND user_id = :user_id
    ");
    return $stmt->execute([':id' => $review_id, ':user_id' => $user_id]);
}