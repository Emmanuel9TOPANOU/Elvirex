document.addEventListener('DOMContentLoaded', () => {
    // 1. Sélection des éléments
    const modal = document.getElementById('project-modal');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    const filterButtons = document.querySelectorAll('.filter-btn');

    // Éléments de la modale
    const modalImage = document.getElementById('modal-image');
    const modalCategory = document.getElementById('modal-category');
    const modalTitle = document.getElementById('modal-title');
    const modalDescription = document.getElementById('modal-description');
    const modalClient = document.getElementById('modal-client');
    const modalResults = document.getElementById('modal-results');
    const modalTags = document.getElementById('modal-tags');
    
    // Nouveaux éléments pour le lien externe du projet
    const linkContainer = document.getElementById('modal-link-container');
    const projectLink = document.getElementById('modal-project-link');

    // ==========================================
    // LOGIQUE DE FILTRAGE
    // ==========================================
    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Mise à jour de l'apparence des boutons
            filterButtons.forEach(b => b.classList.replace('bg-red-600', 'bg-gray-50'));
            filterButtons.forEach(b => b.classList.replace('text-white', 'text-gray-600'));
            btn.classList.replace('bg-gray-50', 'bg-red-600');
            btn.classList.replace('text-gray-600', 'text-white');

            const filter = btn.getAttribute('data-filter');

            portfolioItems.forEach(item => {
                const category = item.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // ==========================================
    // LOGIQUE DE LA MODALE
    // ==========================================
    const openModal = (item) => {
        // Récupération des données (Attributs data-*)
        const image = item.getAttribute('data-image');
        const category = item.getAttribute('data-category');
        const title = item.getAttribute('data-title');
        const description = item.getAttribute('data-description');
        const client = item.getAttribute('data-client');
        const results = item.getAttribute('data-results'); 
        const tags = item.getAttribute('data-tags'); 
        const siteLink = item.getAttribute('data-link');

        // Remplissage texte et image
        if (modalImage) modalImage.src = image || '';
        if (modalCategory) modalCategory.textContent = category || '';
        if (modalTitle) modalTitle.textContent = title || '';
        if (modalDescription) modalDescription.textContent = description || '';
        if (modalClient) modalClient.textContent = client || 'Client Privé';

        // Gestion dynamique du bouton de lien vers le site web
        if (linkContainer && projectLink) {
            if (siteLink && siteLink.trim() !== "") {
                projectLink.href = siteLink;
                linkContainer.classList.remove('hidden');
            } else {
                linkContainer.classList.add('hidden');
                projectLink.href = "";
            }
        }

        // Remplissage des résultats (Liste avec flèche)
        if (modalResults) {
            modalResults.innerHTML = '';
            if (results && results.trim() !== "") {
                results.split(',').forEach(result => {
                    const li = document.createElement('li');
                    li.className = 'flex items-start text-gray-600 text-sm';
                    li.innerHTML = `<span class="text-red-600 mr-2 font-bold">&rarr;</span> <span>${result.trim()}</span>`;
                    modalResults.appendChild(li);
                });
            }
        }

        // Remplissage des tags (Badges)
        if (modalTags) {
            modalTags.innerHTML = '';
            if (tags && tags.trim() !== "") {
                tags.split(',').forEach(tag => {
                    const span = document.createElement('span');
                    span.className = 'bg-gray-200 text-gray-700 text-xs font-semibold px-3 py-1 rounded-full';
                    span.textContent = tag.trim();
                    modalTags.appendChild(span);
                });
            }
        }

        // Affichage
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    // Écouteurs pour l'ouverture
    portfolioItems.forEach(item => {
        item.addEventListener('click', () => openModal(item));
    });

    // Écouteurs pour la fermeture
    document.getElementById('close-modal')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
});