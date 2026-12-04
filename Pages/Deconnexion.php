<?php
session_start(); // Démarre une session

$_SESSION = [];
session_destroy();


// Redirection vers la page d'accueil
header("Location: ./../index.php");
exit(); // S'assure que le script se termine après la redirection
?>