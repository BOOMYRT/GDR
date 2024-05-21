document.addEventListener('DOMContentLoaded', function () {
    // Fonction pour vérifier si un élément est dans le viewport
    function isInViewport(element) {
        const rect = element.getBoundingClientRect(); // Obtient la position de l'élément par rapport à la fenêtre de visualisation
        return (
            rect.top < window.innerHeight && // Vérifie si le sommet de l'élément est en dessous de la hauteur de la fenêtre
            rect.bottom >= 0 // Vérifie si le bas de l'élément n'a pas encore quitté la fenêtre
        );
    }
    
    // Fonction pour montrer les éléments lorsqu'on fait défiler la page
    function showElementsOnScroll() {
        // Sélectionne tous les éléments avec les classes 'seance_texte' et 'horaire_texte'
        document.querySelectorAll('.seance_texte, .horaire_texte').forEach(el => {
            if (isInViewport(el)) { // Si l'élément est dans le viewport
                if (el.classList.contains('seance_texte')) { // Si l'élément a la classe 'seance_texte'
                    el.classList.add('visible-from-right'); // Ajoute la classe pour l'animation depuis la droite
                    el.classList.remove('visible-from-left', 'hidden'); // Enlève les autres classes pour assurer l'affichage correct
                } else if (el.classList.contains('horaire_texte')) { // Si l'élément a la classe 'horaire_texte'
                    el.classList.add('visible-from-left'); // Ajoute la classe pour l'animation depuis la gauche
                    el.classList.remove('visible-from-right', 'hidden'); // Enlève les autres classes pour assurer l'affichage correct
                }
            } 
        });
    }
    
    // Ajoute un écouteur d'événement pour détecter le défilement de la page et exécuter la fonction showElementsOnScroll
    window.addEventListener('scroll', showElementsOnScroll);
    showElementsOnScroll(); // Exécute la fonction au chargement initial de la page pour vérifier l'état initial
});
