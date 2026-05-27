
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budgeto</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
<header class="main-header">
    <div class="logo_container">
        <a href="index.php?page=homepage">
            <img src="public/img/logo.png" alt="Budgeto" class="logo-header"> 
        </a>
    </div>

    <?php if (isset($_SESSION['user'])): ?>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php?page=dashboard" class="btn-header"><button>Tableau de bord</button></a></li>
                <li><a href="index.php?page=depenses" class="btn-header"><button>Dépenses</button></a></li> 
                <li><a href="index.php?page=revenus" class="btn-header"><button>Revenus</button></a></li>
                <li><a href="controller/user/logoutController.php" class="btn-header"><button>Déconnexion</button></a></li>
            </ul>
        

    <?php else: ?>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php?page=connexion" class="btn-header"><button>Se connecter</button></a></li>
                <li><a href="index.php?page=inscription" class="btn-header"><button>S'inscrire</button></a></li>
        </nav>
        
    <?php endif; ?>
    
</header>