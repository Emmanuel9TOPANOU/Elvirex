/**
 * SLIDER PROFESSIONNEL
 */
// Utilisation de chemins relatifs propres (assurez-vous que les images sont dans public/assets/images/)
const slides = [
    {
        image: "/assets/images/Elvi_04.jpg",
        tag: "Communication - Digital - Créativité",
        title: "Donner vie à votre image de marque",
        subtitle: "Agence de communication globale du Bénin",
        text: "Stratégie digitale, création de contenu et accompagnement sur mesure"
    },
    {
        image: "/assets/images/Elvi_46.jpeg",
        tag: "Stratégie - Marketing",
        title: "Propulsez votre croissance numérique",
        subtitle: "Votre partenaire pour le succès en ligne",
        text: "Des campagnes ciblées et des analyses précises pour des résultats mesurables."
    },
    {
        image: "/assets/images/Elvi_37.jpeg",
        tag: "Identité - Design",
        title: "Créez une présence inoubliable",
        subtitle: "Experts en branding et UX/UI",
        text: "Un design percutant qui captive et fidélise votre audience."
    }
];

let currentSlide = 0;
let isTransitioning = false;
let slideInterval;

const slideElements = {
    bgImage: document.getElementById('bg-image'),
    tag: document.getElementById('slide-tag'),
    title: document.getElementById('slide-title'),
    subtitle: document.getElementById('slide-subtitle'),
    text: document.getElementById('slide-text'),
    cta: document.getElementById('cta-button'),
    indicators: document.getElementById('slide-indicators')
};

// Éléments à animer pendant la transition
const animatedElements = [
    slideElements.tag, 
    slideElements.title, 
    slideElements.subtitle, 
    slideElements.text, 
    slideElements.cta
].filter(el => el !== null);

function updateContent(index) {
    if (isTransitioning || !slideElements.bgImage) return;
    isTransitioning = true;

    const slide = slides[index];
    const fadeDuration = 500; // Durée du fondu sortant

    // 1. Sortie
    slideElements.bgImage.style.opacity = '0';
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(15px)';
    });

    // 2. Changement des données
    setTimeout(() => {
        slideElements.bgImage.src = slide.image;
        slideElements.tag.textContent = slide.tag;
        slideElements.title.textContent = slide.title;
        slideElements.subtitle.textContent = slide.subtitle;
        slideElements.text.textContent = slide.text;

        // 3. Entrée
        slideElements.bgImage.style.opacity = '0.3'; // Niveau d'opacité final
        
        animatedElements.forEach((el, i) => {
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, i * 100); // Effet cascade
        });

        updateIndicators(index);
        
        // Débloquer la transition
        setTimeout(() => { 
            isTransitioning = false; 
        }, 800);
    }, fadeDuration);
}

function updateIndicators(index) {
    if (!slideElements.indicators) return;
    const dots = slideElements.indicators.querySelectorAll('span');
    dots.forEach((dot, i) => {
        if (i === index) {
            dot.classList.add('bg-yellow-500', 'w-6');
            dot.classList.remove('bg-white', 'opacity-50', 'w-2.5');
        } else {
            dot.classList.remove('bg-yellow-500', 'w-6');
            dot.classList.add('bg-white', 'opacity-50', 'w-2.5');
        }
    });
}

const startAutoSlide = () => {
    clearInterval(slideInterval);
    slideInterval = setInterval(() => {
        currentSlide = (currentSlide + 1) % slides.length;
        updateContent(currentSlide);
    }, 7000); // 7 secondes par slide
};

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', () => {
    if (slides.length > 0) {
        // Création des points indicateurs
        if (slideElements.indicators) {
            slides.forEach((_, i) => {
                const dot = document.createElement('span');
                dot.className = 'w-2.5 h-2.5 rounded-full transition-all duration-300 cursor-pointer bg-white opacity-50 mx-1';
                dot.onclick = () => {
                    if (!isTransitioning && currentSlide !== i) {
                        currentSlide = i;
                        updateContent(i);
                        startAutoSlide();
                    }
                };
                slideElements.indicators.appendChild(dot);
            });
        }
        updateIndicators(0);
        startAutoSlide();
    }
});

// Boutons Suivant/Précédent
document.getElementById('next-btn')?.addEventListener('click', () => {
    if (!isTransitioning) {
        currentSlide = (currentSlide + 1) % slides.length;
        updateContent(currentSlide);
        startAutoSlide();
    }
});

document.getElementById('prev-btn')?.addEventListener('click', () => {
    if (!isTransitioning) {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateContent(currentSlide);
        startAutoSlide();
    }
});