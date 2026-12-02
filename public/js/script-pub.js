
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.emission-filter');
    const cards = document.querySelectorAll('.emission-card');
    const normalize = value => (value || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const filter = button.dataset.emissionFilter;

            filterButtons.forEach(filterButton => {
                const active = filterButton === button;
                filterButton.classList.toggle('active', active);
                filterButton.classList.toggle('bg-[#CA161A]', active);
                filterButton.classList.toggle('text-white', active);
                filterButton.classList.toggle('bg-white', !active);
                filterButton.classList.toggle('text-gray-700', !active);
                filterButton.setAttribute('aria-pressed', String(active));
            });

            cards.forEach(card => {
                card.hidden = filter !== 'all'
                    && normalize(card.dataset.category) !== normalize(filter);
            });
        });
    });
});