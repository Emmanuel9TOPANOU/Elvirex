document.addEventListener('DOMContentLoaded', () => {
    const cards = Array.from(document.querySelectorAll('.portfolio-card'));
    const filterButtons = document.querySelectorAll('#filter-buttons .filter-btn');
    const pagination = document.getElementById('portfolio-pagination');
    const emptyMessage = document.getElementById('portfolio-empty');
    const perPage = 6;
    let activeFilter = 'all';
    let currentPage = 1;

    const normalizeText = value => (value || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');

    function matchesFilter(card) {
        if (activeFilter === 'all') return true;

        const category = normalizeText(card.dataset.category);
        const filter = normalizeText(activeFilter);

        if (filter === 'creation web') {
            return category === 'web' || category === 'creation web';
        }

        return category === filter;
    }

    function renderPagination(totalPages) {
        if (!pagination) return;
        pagination.replaceChildren();

        if (totalPages <= 1) {
            pagination.style.display = 'none';
            return;
        }

        pagination.style.display = 'flex';
        for (let page = 1; page <= totalPages; page++) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `portfolio-page-btn${page === currentPage ? ' current' : ''}`;
            button.textContent = page;
            if (page === currentPage) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = page;
                render();
            });
            pagination.appendChild(button);
        }

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'portfolio-page-btn';
        nextButton.textContent = 'Suivant';
        nextButton.disabled = currentPage === totalPages;
        nextButton.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                render();
            }
        });
        pagination.appendChild(nextButton);
    }

    function render() {
        const matchedCards = cards.filter(matchesFilter);
        const totalPages = Math.ceil(matchedCards.length / perPage);
        currentPage = Math.min(currentPage, Math.max(totalPages, 1));

        cards.forEach(card => {
            card.hidden = true;
        });

        const start = (currentPage - 1) * perPage;
        matchedCards.slice(start, start + perPage).forEach(card => {
            card.hidden = false;
        });

        if (emptyMessage) emptyMessage.hidden = matchedCards.length > 0;
        renderPagination(totalPages);
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;
            currentPage = 1;

            filterButtons.forEach(filterButton => {
                filterButton.classList.remove('active');
                filterButton.setAttribute('aria-pressed', 'false');
            });
            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');
            render();
        });
    });

    render();
});
