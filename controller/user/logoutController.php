<?php
session_start();

// détruire toutes les variables de session
$_SESSION = [];

session_destroy();

header("Location:../../index.php?page=homepage");
exit;