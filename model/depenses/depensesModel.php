<?php
class Depense
{
    private $bdd;
    function __construct($bdd){
        $this->bdd = $bdd;
    }

    public function enregistrerDepense($objet, $montant, $date_transaction, $id_cat_dep, $commentaire, $id_user){
        
        $req = $this->bdd->prepare("INSERT INTO depense (objet, montant, date_transaction, id_cat_dep, commentaire, id_user) 
        VALUES (:objet, :montant, :date_transaction, :id_cat_dep, :commentaire, :id_user)");
        
        $req->bindParam(":objet", $objet);
        $req->bindParam(":montant", $montant);
        $req->bindParam(":date_transaction", $date_transaction);
        $req->bindParam(":id_cat_dep", $id_cat_dep);
        $req->bindParam(":commentaire", $commentaire);
        $req->bindParam(":id_user", $id_user); // On lie l'ID de l'utilisateur

        return $req->execute();
    }

    // 2. On ajoute $id_user en paramètre pour filtrer l'affichage
    public function getDepenses($id_user) {
        // On ajoute la clause WHERE d.id_user = :id_user
        $sql = "SELECT d.id_depense, d.date_transaction, d.objet, d.montant, d.commentaire, c.nom_categorie 
                FROM depense d
                LEFT JOIN categorie_dep c ON d.id_cat_dep = c.id_cat_dep
                WHERE d.id_user = :id_user
                ORDER BY d.date_transaction DESC";
                
        $req = $this->bdd->prepare($sql);
        $req->bindParam(":id_user", $id_user);
        $req->execute();
        
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
public function ajouterCategorie($nom_categorie, $id_user) {
        // Ajouter une nouvelle categorie qui n'éxistait pas
        $req = $this->bdd->prepare("INSERT INTO categorie_dep (nom_categorie, id_user) VALUES (:nom_categorie, :id_user)");
        $req->bindParam(":nom_categorie", $nom_categorie);
        $req->bindParam(":id_user", $id_user);
        
        if ($req->execute()){
            // Correction : lastInsertId() avec un "d" minuscule
            return $this->bdd->lastInsertId(); 
        }
        return false;
}
public function getCategories($id_user) {
        $req = $this->bdd->prepare("SELECT id_cat_dep, nom_categorie FROM categorie_dep WHERE id_user = :id_user OR id_user IS NULL ORDER BY nom_categorie ASC");
        $req->bindParam(":id_user", $id_user);
        $req->execute();
        
        return $req->fetchAll(PDO::FETCH_ASSOC);}
}
?>
