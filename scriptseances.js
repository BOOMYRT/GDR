
document.addEventListener('DOMContentLoaded', function () {
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight)
        );
    }

    function showElementsOnScroll() {
        document.querySelectorAll('.seance_texte, .horaire_texte').forEach(el => {
            if (isInViewport(el)) {
                if (el.classList.contains('from-left')) {
                    el.classList.add('visible-from-left');
                    el.classList.remove('hidden');
                } else if (el.classList.contains('from-right')) {
                    el.classList.add('visible-from-right');
                    el.classList.remove('hidden');
                }
            } else {
                el.classList.remove('visible-from-left', 'visible-from-right', 'visible');
                el.classList.add('hidden');
            }
        });
    }

    window.addEventListener('scroll', showElementsOnScroll);
    showElementsOnScroll(); // Pour vérifier l'état initial lors du chargement de la page
});
