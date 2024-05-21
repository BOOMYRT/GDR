document.addEventListener('DOMContentLoaded', function () {
    // Fonction pour vérifier si un élément est dans le viewport
    function isInViewport(element) {
        const rect = element.getBoundingClientRect(); // Obtient la position de l'élément par rapport à la fenêtre de visualisation
        return (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) && // Vérifie si le sommet de l'élément est en dessous de la hauteur de la fenêtre
            rect.bottom >= 0 // Vérifie si le bas de l'élément n'a pas encore quitté la fenêtre
        );
    }

    // Fonction pour montrer les éléments lorsqu'on fait défiler la page
    function showElementsOnScroll() {
        document.querySelectorAll('.seance_texte, .horaire_texte').forEach(el => { // Sélectionne tous les éléments avec les classes 'seance_texte' et 'horaire_texte'
            if (isInViewport(el)) { // Si l'élément est dans le viewport
                el.classList.add('visible-from-right'); // Ajoute la classe pour l'animation d'entrée depuis la droite
                el.classList.remove('hidden'); // Enlève la classe 'hidden' pour s'assurer que l'élément est visible
            }
        });
    }

    // Ajoute un écouteur d'événement pour détecter le défilement de la page et exécuter la fonction showElementsOnScroll
    window.addEventListener('scroll', showElementsOnScroll);
    showElementsOnScroll(); // Exécute la fonction au chargement initial de la page pour vérifier l'état initial
});
