<?php
session_start(); // Démarre une session

// Déconnexion de l'utilisateur en supprimant la variable de session 'connected' et 'inscription_success'
unset($_SESSION['connected']);
unset($_SESSION['inscription_success']);


// Redirection vers la page d'accueil
header("Location: ./../index.php");
exit(); // S'assurer que le script se termine après la redirection
?>