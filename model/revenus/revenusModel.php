<?php
class Revenu
{
    private $bdd;
    function __construct($bdd){
        $this->bdd = $bdd;
    }

    public function ajouterCategorie($nom_categorie, $id_user) {
        // Ajouter une nouvelle categorie qui n'éxistait pas
        $req = $this->bdd->prepare("INSERT INTO categorie_rev (nom_categorie, id_user) VALUES (:nom_categorie, :id_user)");
        $req->bindParam(":nom_categorie", $nom_categorie);
        $req->bindParam(":id_user", $id_user);
        
        if ($req->execute()){
            // Correction : lastInsertId() avec un "d" minuscule
            return $this->bdd->lastInsertId(); 
        }
        return false;
}
    public function getCategories($id_user) {
        $req = $this->bdd->prepare("SELECT id_cat_rev, nom_categorie FROM categorie_rev WHERE id_user = :id_user OR id_user IS NULL ORDER BY nom_categorie ASC");
        $req->bindParam(":id_user", $id_user);
        $req->execute();
        
        return $req->fetchAll(PDO::FETCH_ASSOC);
        }
     public function enregistrerRevenus($objet, $montant, $date_transaction, $id_cat_rev, $commentaire, $id_user){
        
        $req = $this->bdd->prepare("INSERT INTO revenu (objet, montant, date_transaction, id_cat_rev, commentaire, id_user) 
        VALUES (:objet, :montant, :date_transaction, :id_cat_rev, :commentaire, :id_user)");
        
        $req->bindParam(":objet", $objet);
        $req->bindParam(":montant", $montant);
        $req->bindParam(":date_transaction", $date_transaction);
        $req->bindParam(":id_cat_rev", $id_cat_rev);
        $req->bindParam(":commentaire", $commentaire);
        $req->bindParam(":id_user", $id_user); // On lie l'ID de l'utilisateur

        return $req->execute();
    }

    
    public function getRevenus($id_user) {
        
        $sql = "SELECT r.id_revenu, r.date_transaction, r.objet, r.montant, r.commentaire, c.nom_categorie 
                FROM revenu r
                LEFT JOIN categorie_rev c ON r.id_cat_rev = c.id_cat_rev
                WHERE r.id_user = :id_user
                ORDER BY r.date_transaction DESC";
                
        $req = $this->bdd->prepare($sql);
        $req->bindParam(":id_user", $id_user);
        $req->execute();
        
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>