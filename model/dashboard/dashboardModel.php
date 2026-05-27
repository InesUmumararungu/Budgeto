<?php
class DashboardModel
{
    private $bdd;

    function __construct($bdd){
        $this->bdd = $bdd;
    }

    // Récupérer le mois et l'année de la toute dernière transaction de l'utilisateur
    public function getDernierePeriodeActive($id_user) {
        $sql = "SELECT MONTH(date_transaction) as mois, YEAR(date_transaction) as annee 
                FROM (
                    SELECT date_transaction FROM depense WHERE id_user = :id_user
                    UNION ALL
                    SELECT date_transaction FROM revenu WHERE id_user = :id_user
                ) as toutes_transactions 
                ORDER BY date_transaction DESC LIMIT 1";
                
        $req = $this->bdd->prepare($sql);
        $req->bindParam(":id_user", $id_user);
        $req->execute();
        
        $resultat = $req->fetch(PDO::FETCH_ASSOC);
        
        // Si l'utilisateur n'a aucune transaction, on retourne par défaut le mois et l'année en cours
        if (!$resultat) {
            return [
                'mois' => (int)date('m'),
                'annee' => (int)date('Y')
            ];
        }
        
        return $resultat;
    }

    // Récupérer le total des revenus pour un mois et une année spécifiques
    public function getTotalRevenusMois($id_user, $mois, $annee) {
        $req = $this->bdd->prepare("SELECT SUM(montant) as total FROM revenu WHERE id_user = :id_user AND MONTH(date_transaction) = :mois AND YEAR(date_transaction) = :annee");
        $req->bindParam(":id_user", $id_user);
        $req->bindParam(":mois", $mois, PDO::PARAM_INT);
        $req->bindParam(":annee", $annee, PDO::PARAM_INT);
        $req->execute();
        $resultat = $req->fetch(PDO::FETCH_ASSOC);
        return $resultat['total'] ? $resultat['total'] : 0;
    }

    // Récupérer le total des dépenses pour un mois et une année spécifiques
    public function getTotalDepensesMois($id_user, $mois, $annee) {
        $req = $this->bdd->prepare("SELECT SUM(montant) as total FROM depense WHERE id_user = :id_user AND MONTH(date_transaction) = :mois AND YEAR(date_transaction) = :annee");
        $req->bindParam(":id_user", $id_user);
        $req->bindParam(":mois", $mois, PDO::PARAM_INT);
        $req->bindParam(":annee", $annee, PDO::PARAM_INT);
        $req->execute();
        $resultat = $req->fetch(PDO::FETCH_ASSOC);
        return $resultat['total'] ? $resultat['total'] : 0;
    }

    // Récupérer les dépenses groupées par catégorie pour un mois et une année spécifiques
    public function getDepensesParCategorieMois($id_user, $mois, $annee) {
        $sql = "SELECT c.nom_categorie, SUM(d.montant) as total 
                FROM depense d 
                JOIN categorie_dep c ON d.id_cat_dep = c.id_cat_dep 
                WHERE d.id_user = :id_user 
                AND MONTH(d.date_transaction) = :mois 
                AND YEAR(d.date_transaction) = :annee
                GROUP BY d.id_cat_dep";
        $req = $this->bdd->prepare($sql);
        $req->bindParam(":id_user", $id_user);
        $req->bindParam(":mois", $mois, PDO::PARAM_INT);
        $req->bindParam(":annee", $annee, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les revenus groupés par catégorie pour un mois et une année spécifiques
    public function getRevenusParCategorieMois($id_user, $mois, $annee) {
        $sql = "SELECT c.nom_categorie, SUM(r.montant) as total 
                FROM revenu r 
                JOIN categorie_rev c ON r.id_cat_rev = c.id_cat_rev 
                WHERE r.id_user = :id_user 
                AND MONTH(r.date_transaction) = :mois 
                AND YEAR(r.date_transaction) = :annee
                GROUP BY r.id_cat_rev";
        $req = $this->bdd->prepare($sql);
        $req->bindParam(":id_user", $id_user);
        $req->bindParam(":mois", $mois, PDO::PARAM_INT);
        $req->bindParam(":annee", $annee, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>