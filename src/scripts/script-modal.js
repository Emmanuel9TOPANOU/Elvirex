document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('project-modal');
    const closeModalButton = document.getElementById('close-modal');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    const modalImage = document.getElementById('modal-image');
    const modalCategory = document.getElementById('modal-category');
    const modalBreadcrumbTitle = document.getElementById('modal-breadcrumb-title');
    const modalCategoryDetail = document.getElementById('modal-category-detail');
    const modalDescription = document.getElementById('modal-description');
    const modalClient = document.getElementById('modal-client');
    const modalResultsSection = document.getElementById('modal-results-section');
    const modalResults = document.getElementById('modal-results');
    const modalTags = document.getElementById('modal-tags');

    if (!modal || !closeModalButton) {
        return;
    }

    let previousBodyOverflow = '';

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = previousBodyOverflow;
    };

    const openModal = (item) => {
        const image = item.getAttribute('data-image');
        const category = item.getAttribute('data-category') || '';
        const title = item.getAttribute('data-title');
        const description = item.getAttribute('data-description') || '';
        const client = item.getAttribute('data-client') || 'Non renseigné';
        const results = (item.getAttribute('data-results') || '').split(',').map(result => result.trim()).filter(Boolean);
        const tags = (item.getAttribute('data-tags') || '').split(',').map(tag => tag.trim()).filter(Boolean);

        if (modalImage) {
            modalImage.src = image || '';
            modalImage.alt = title || '';
        }
        if (modalCategory) modalCategory.textContent = category || '';
        if (modalBreadcrumbTitle) modalBreadcrumbTitle.textContent = title || '';
        if (modalCategoryDetail) modalCategoryDetail.textContent = category || 'Non renseignée';
        if (modalDescription) modalDescription.textContent = description || '';
        if (modalClient) modalClient.textContent = client || '';

        if (modalResults) {
            modalResults.replaceChildren(...results.map(result => {
                const item = document.createElement('li');
                item.textContent = result;

                return item;
            }));
        }
        if (modalResultsSection) modalResultsSection.classList.toggle('hidden', results.length === 0);

        if (modalTags) {
            modalTags.replaceChildren(...tags.map(tag => {
                const span = document.createElement('span');
                span.textContent = tag;

                return span;
            }));
        }

        previousBodyOverflow = document.body.style.overflow;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        closeModalButton.focus();
    };

    portfolioItems.forEach(item => {
        item.addEventListener('click', (e) => {
            if (e.target instanceof Element && e.target.closest('a')) e.preventDefault();
            openModal(item);
        });
    });

    closeModalButton.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
});