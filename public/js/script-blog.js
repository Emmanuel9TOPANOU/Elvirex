document.addEventListener("DOMContentLoaded", () => {
    // --- 1. Sélecteurs
    const searchInput = document.getElementById('searchInput') || document.querySelector("input[placeholder='Rechercher un article...']");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const articles = document.querySelectorAll(".blog-card");
    const articlesCountSpan = document.getElementById('articles-count');
    const articlesTitle = document.getElementById('latest-articles-title') || document.querySelector('.container');

    let activeCategory = "all";

    // --- 2. Fonction de Filtrage Unifiée (Recherche + Catégorie)
    function filterArticles() {
        const searchValue = searchInput ? searchInput.value.toLowerCase().trim() : "";
        let visibleCount = 0;

        articles.forEach(article => {
            const category = article.dataset.category ? article.dataset.category.toLowerCase() : "";
            const title = article.querySelector("h3") ? article.querySelector("h3").textContent.toLowerCase() : "";
            const content = article.querySelector("p") ? article.querySelector("p").textContent.toLowerCase() : "";

            const matchCategory = activeCategory === "all" || category === activeCategory.toLowerCase();
            const matchSearch = title.includes(searchValue) || content.includes(searchValue) || category.includes(searchValue);

            if (matchCategory && matchSearch) {
                article.classList.remove("hidden");
                article.style.display = 'block'; // Assure la compatibilité avec vos anciens styles
                visibleCount++;
            } else {
                article.classList.add("hidden");
                article.style.display = 'none';
            }
        });

        // Mise à jour du compteur
        if (articlesCountSpan) {
            articlesCountSpan.textContent = visibleCount;
        }
    }

    // --- 3. Événements de Recherche
    if (searchInput) {
        searchInput.addEventListener("input", filterArticles);
        
        // Défilement lors de l'appui sur Entrée
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                smoothScrollTo(articlesTitle, 1000, 'start');
            }
        });
    }

    // --- 4. Événements de Catégorie
    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.category;

            // Gestion des classes actives
            filterButtons.forEach(btn => btn.classList.remove("bg-red-600", "text-white"));
            button.classList.add("bg-red-600", "text-white");

            filterArticles();

            // Défilement fluide vers les résultats
            if (articlesTitle) {
                setTimeout(() => {
                    smoothScrollTo(articlesTitle, 800, 'start');
                    
                    // Centrer le premier article visible après un court délai
                    setTimeout(() => {
                        const firstVisible = Array.from(articles).find(card => card.style.display !== 'none' && !card.classList.contains('hidden'));
                        if (firstVisible) smoothScrollTo(firstVisible, 800, 'center');
                    }, 400);
                }, 50);
            }
        });
    });

    // --- 5. Chargement Dynamique d'Article (via URL)
    const getUrlParameter = (name) => {
        const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        const results = regex.exec(location.search);
        return results === null ? null : decodeURIComponent(results[1].replace(/\+/g, ' '));
    };

    const articleId = getUrlParameter('id');
    // On vérifie si articlesData existe (variable globale attendue)
    if (typeof articlesData !== 'undefined' && articleId && articlesData[articleId]) {
        loadArticleContent(articlesData[articleId]);
    }

    // Initialisation du compteur au chargement
    filterArticles();
});

/**
 * Utilitaire : Défilement fluide personnalisé
 */
function smoothScrollTo(el, duration = 1000, block = 'start') {
    if (!el) return;

    const rect = el.getBoundingClientRect();
    const header = document.querySelector('header');
    const headerHeight = header ? header.offsetHeight : 0;
    const startY = window.pageYOffset;

    let targetY;
    if (block === 'center') {
        targetY = startY + rect.top + (rect.height / 2) - (window.innerHeight / 2);
    } else {
        targetY = startY + rect.top - headerHeight - 20;
    }

    const distance = targetY - startY;
    const startTime = performance.now();

    function easeInOutQuad(t) { return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t; }

    function step(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = easeInOutQuad(progress);
        window.scrollTo(0, Math.round(startY + (distance * eased)));
        if (elapsed < duration) requestAnimationFrame(step);
    }

    requestAnimationFrame(step);
}