<?php
session_start(); // Démarre une session

// Déconnexion de l'utilisateur en supprimant la variable de session 'connected' et 'connexion_success'
unset($_SESSION['connected']);
unset($_SESSION['connexion_success']);


// Redirection vers la page d'accueil
header("Location: ./../index.php");
exit(); // S'assure que le script se termine après la redirection
?>