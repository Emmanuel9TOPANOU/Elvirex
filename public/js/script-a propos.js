document.addEventListener("DOMContentLoaded", () => {
    
    // --- 1. GESTION DES COMPTEURS ---
    const counters = document.querySelectorAll(".counter");
    const statsSection = document.querySelector(".bg-gradient-to-r");
    let started = false;

    const animateCounter = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute("data-target");
            const duration = 2000; // Animation sur 2 secondes
            let startTime = null;

            // Révèle le chiffre proprement
            counter.style.transition = "opacity 0.5s ease";
            counter.classList.add("opacity-100");

            const step = (timestamp) => {
                if (!startTime) startTime = timestamp;
                const progress = Math.min((timestamp - startTime) / duration, 1);
                
                // Formule d'accélération/décélération (easeOutExpo)
                const easedProgress = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                
                const value = Math.floor(easedProgress * target);
                counter.innerText = value;

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    counter.innerText = target;
                }
            };
            requestAnimationFrame(step);
        });
    };

    // Intersection Observer pour déclencher les chiffres
    if (statsSection) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !started) {
                started = true;
                animateCounter();
            }
        }, { threshold: 0.3 });
        observer.observe(statsSection);
    }

    // --- 2. GESTION DE LA SECTION ABOUT (IMAGE FOND) ---
    const aboutSection = document.getElementById("about-section");
    if (aboutSection) {
        // On récupère l'URL de l'image de fond proprement
        const bgStyle = window.getComputedStyle(aboutSection).backgroundImage;
        const imageUrl = bgStyle.replace(/url\(['"]?(.*?)['"]?\)/, '$1');

        if (imageUrl && imageUrl !== 'none') {
            const img = new Image();
            img.src = imageUrl;
            img.onload = () => {
                aboutSection.classList.add("opacity-100");
            };
            // Sécurité : si l'image met trop de temps, on affiche quand même après 2s
            setTimeout(() => aboutSection.classList.add("opacity-100"), 2000);
        } else {
            aboutSection.classList.add("opacity-100");
        }
    }
});