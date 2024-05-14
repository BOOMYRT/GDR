<?php
session_start(); // Démarre une session

// Déconnexion de l'utilisateur en supprimant la variable de session 'connected'
unset($_SESSION['connected']);

// Redirection vers la page d'accueil ou une autre page après la déconnexion
header("Location: ./../index.php");
exit(); // S'assurer que le script se termine après la redirection
?>
