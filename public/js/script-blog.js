document.addEventListener("DOMContentLoaded", () => {
    const filterButtons = document.querySelectorAll(".blog-tabs .filter-btn");
    const cards = Array.from(document.querySelectorAll(".blog-card"));
    const pagination = document.getElementById("blog-pagination");
    const perPage = 6;
    let activeCategory = "all";
    let currentPage = 1;

    function normalizeCategory(category) {
        const value = (category || "")
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");
        if (value.includes("brand")) return "branding";
        if (value.includes("market") || value.includes("digital") || value.includes("pub")) return "marketing";
        if (value.includes("web") || value.includes("creation")) return "web";
        if (value.includes("community") || value.includes("communaute")) return "community";
        if (value.includes("evenement") || value.includes("event")) return "event";
        if (value.includes("communication") || value.includes("conseil")) return "communication";
        if (value.includes("formation")) return "formations";
        return value;
    }

    function matchingCards() {
        return cards.filter(card => {
            if (activeCategory === "all") return true;
            return normalizeCategory(card.dataset.category) === normalizeCategory(activeCategory);
        });
    }

    function renderPagination(totalPages) {
        if (!pagination) return;
        pagination.innerHTML = "";

        if (totalPages <= 1) {
            pagination.style.display = "none";
            return;
        }

        pagination.style.display = "flex";
        for (let page = 1; page <= totalPages; page++) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = `blog-page-btn${page === currentPage ? " current" : ""}`;
            button.textContent = page;
            button.addEventListener("click", () => {
                currentPage = page;
                render();
            });
            pagination.appendChild(button);
        }

        const next = document.createElement("button");
        next.type = "button";
        next.className = "blog-page-btn";
        next.textContent = "Suivant";
        next.disabled = currentPage === totalPages;
        next.addEventListener("click", () => {
            if (currentPage < totalPages) {
                currentPage++;
                render();
            }
        });
        pagination.appendChild(next);
    }

    function render() {
        const visibleCards = matchingCards();
        const totalPages = Math.ceil(visibleCards.length / perPage);
        if (currentPage > totalPages) currentPage = 1;

        cards.forEach(card => card.style.display = "none");

        const start = (currentPage - 1) * perPage;
        visibleCards.slice(start, start + perPage).forEach(card => {
            card.style.display = "block";
        });

        const emptyMessage = document.getElementById("blog-empty");
        if (emptyMessage) emptyMessage.hidden = visibleCards.length > 0;
        renderPagination(totalPages);
    }

    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.category;
            currentPage = 1;
            filterButtons.forEach(item => {
                item.classList.remove("active");
                item.setAttribute("aria-pressed", "false");
            });
            button.classList.add("active");
            button.setAttribute("aria-pressed", "true");
            render();
        });
    });

    render();
});