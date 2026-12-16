// Ajouter un événement de clic au bouton 'Voir plus'
document.getElementById('voir-plus').addEventListener('click', function() {
    // Récupérer l'élément contenant le contenu détaillé
    var contenuDetaille = document.getElementById('contenu-detaille');
    // Récupérer l'élément de la section suivante
    var nextSection = document.getElementById('next-section');

    // Calculer la position cible pour centrer le contenu détaillé dans la fenêtre
    // nextSection.offsetTop : Obtient la position verticale de la section suivante par rapport au haut de la page.
    // window.innerHeight / 2 : Obtient la moitié de la hauteur de la fenêtre du navigateur.
    // contenuDetaille.offsetHeight / 2 : Obtient la moitié de la hauteur de l'élément contenant le contenu détaillé.
    var targetPosition = nextSection.offsetTop - (window.innerHeight / 2) + (contenuDetaille.offsetHeight / 2);

    // Faire défiler la fenêtre jusqu'à la position cible de manière fluide
    window.scrollTo({ top: targetPosition, behavior: 'smooth' });
});
