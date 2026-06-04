<?php

class Produit {
    private PDO $pdo;

    public function __construct(PDO $db) {
        $this->pdo = $db;
    }

    public function getProduitsParCategorieOrGenre($filtre = null) {
        if ($filtre) {
            $filtre = strtolower(trim($filtre));

            if ($filtre === 'enfant') {
                $sql = "SELECT * FROM produits 
                        WHERE genre LIKE '%fille%' OR genre LIKE '%garcon%' OR type_produit LIKE '%enfant%'
                        ORDER BY id DESC"; 
                return $this->pdo->query($sql);
            }

            $f = "%" . $filtre . "%";
            $sql = "SELECT * FROM produits 
                    WHERE type_produit LIKE :f OR genre LIKE :f
                    ORDER BY id DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':f' => $f]);
            return $stmt;

        } else {
            return $this->pdo->query("SELECT * FROM produits ORDER BY id DESC");
        }
    }

    public function rechercherProduits($query) {
        $q = "%" . $query . "%";
        $sql = "SELECT * FROM produits 
                WHERE nom LIKE :q OR type_produit LIKE :q OR genre LIKE :q
                ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':q' => $q]);
        return $stmt;
    }

    public function getProduitById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM produits WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function ajouterProduit($nom, $prix, $type, $genre, $image, $cadeau = '') {
        $sql = "INSERT INTO produits (nom, prix, type_produit, genre, image, cadeau) 
                VALUES (:nom, :prix, :type, :genre, :img, :cadeau)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nom'    => $nom,
            ':prix'   => $prix,
            ':type'   => $type,
            ':genre'  => $genre,
            ':img'    => $image,
            ':cadeau' => $cadeau,
        ]);
    }

    public function modifierProduit($id, $nom, $prix, $type, $genre, $image, $cadeau = '') {
        $sql = "UPDATE produits 
                SET nom = :nom, prix = :prix, type_produit = :type, 
                    genre = :genre, image = :img, cadeau = :cadeau
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id'     => $id,
            ':nom'    => $nom,
            ':prix'   => $prix,
            ':type'   => $type,
            ':genre'  => $genre,
            ':img'    => $image,
            ':cadeau' => $cadeau,
        ]);
    }

    public function supprimerProduit($id) {
        $stmt = $this->pdo->prepare("DELETE FROM produits WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>