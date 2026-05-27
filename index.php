<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include('view/commun/header.php');

$page = isset($_GET['page']) ? $_GET['page'] : 'homepage';

switch($page){

    case 'inscription':
        include('view/user/inscription.php');
        break;
    case 'connexion':
        include('view/user/connexion.php');
        break;
    
    case 'dashboard':
        include('view/dashboard/dashboard.php');
        break;

    case 'homepage':
        include('view/homepage.php');
        break;

    case 'depenses':
        include ('view/depenses/depenses.php');
        break;
    case 'revenus':
        include ('view/revenus/revenus.php');
        break;

    default:
        include('view/homepage.php');
        break;

}
include('view/commun/footer.php');

?>