document.addEventListener('DOMContentLoaded', function () {
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top < window.innerHeight && // L'élément commence à entrer dans le viewport par le bas
            rect.bottom >= 0 // L'élément n'a pas encore complètement quitté le viewport par le haut
        );
    }
    
    function showElementsOnScroll() {
        document.querySelectorAll('.seance_texte, .horaire_texte').forEach(el => {
            if (isInViewport(el)) {
                if (el.classList.contains('seance_texte')) {
                    el.classList.add('visible-from-right');
                    el.classList.remove('visible-from-left', 'hidden');
                } else if (el.classList.contains('horaire_texte')) {
                    el.classList.add('visible-from-left');
                    el.classList.remove('visible-from-right', 'hidden');
                }
            } else {
                el.classList.add('hidden');
                el.classList.remove('visible-from-left', 'visible-from-right');
            }
        });
    }
    
    window.addEventListener('scroll', showElementsOnScroll);
    showElementsOnScroll(); // Pour vérifier l'état initial lors du chargement de la page
});
