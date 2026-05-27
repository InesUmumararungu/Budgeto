<?php 
include ('bdd/bdd.php');
include ('model/dashboard/dashboardModel.php');

$dashboardModele = new DashboardModel($bdd);
$id_user = $_SESSION['user']['id_user'];

// 1. Trouver dynamiquement la dernière période enregistrée en BDD
$periode = $dashboardModele->getDernierePeriodeActive($id_user);
$moisActuel = $periode['mois'];
$anneeActuelle = $periode['annee'];

// Tableau pour traduire le numéro du mois en texte français
$moisEnFrancais = [
    1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril', 
    5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août', 
    9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
];
$nomMoisAffiche = $moisEnFrancais[$moisActuel] . " " . $anneeActuelle;

// 2. Récupération des totaux basés sur cette période
$totalRevenus = $dashboardModele->getTotalRevenusMois($id_user, $moisActuel, $anneeActuelle);
$totalDepenses = $dashboardModele->getTotalDepensesMois($id_user, $moisActuel, $anneeActuelle);
$resteAVivre = $totalRevenus - $totalDepenses;

// 3. Récupération des données pour les graphiques basées sur cette période
$depensesData = $dashboardModele->getDepensesParCategorieMois($id_user, $moisActuel, $anneeActuelle);
$revenusData = $dashboardModele->getRevenusParCategorieMois($id_user, $moisActuel, $anneeActuelle);

// 4. Encodage en JSON pour Chart.js
$depensesLabels = json_encode(array_column($depensesData, 'nom_categorie'));
$depensesMontants = json_encode(array_column($depensesData, 'total'));

$revenusLabels = json_encode(array_column($revenusData, 'nom_categorie'));
$revenusMontants = json_encode(array_column($revenusData, 'total'));
?>