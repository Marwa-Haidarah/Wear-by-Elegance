<?php

class Commande {
    private PDO $pdo;

    public function __construct(PDO $db) { 
        $this->pdo = $db; 
    }

    public function enregistrer($user_id, $total, $panier, $adresse, $tel) {
        
        $sql = "INSERT INTO commande (user_id, total, statut, adresse_livraison, telephone, created_at) 
                VALUES (:uid, :total, 'en_attente', :adr, :tel, NOW())";
        
        $stmt = $this->pdo->prepare($sql);
        $succes = $stmt->execute([
            ':uid'   => $user_id,
            ':total' => $total,
            ':adr'   => $adresse,
            ':tel'   => $tel
        ]);

        if ($succes) {
         
            $id_commande = $this->pdo->lastInsertId();

            foreach ($panier as $id_p => $qte) {


            $stmtP = $this->pdo->prepare("SELECT prix FROM produits WHERE id = ?");
                $stmtP->execute([$id_p]);
                $p = $stmtP->fetch(PDO::FETCH_ASSOC);

                if ($p) {
                    $sql_d = "INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire) 
                              VALUES (?, ?, ?, ?)";
                    $stmtD = $this->pdo->prepare($sql_d);
                    $stmtD->execute([$id_commande, $id_p, $qte, $p['prix']]);
                }
            }
            return true;
        }

        return false;
    }


}
?>