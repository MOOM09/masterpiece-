
const carouselStage = document.querySelector(".cityCarouselStage");
const carouselCards = [...document.querySelectorAll(".cityCarouselCard")];

if (carouselStage && carouselCards.length > 0) {
    const direction = getComputedStyle(carouselStage).direction === "rtl" ? -1 : 1;
    let activeIndex = 0;
    let touchStartX = 0;
    let resizeFrame = null;

    function updateCarousel() {
        const totalCards = carouselCards.length;
        const isMobile = window.innerWidth <= 620;
        const cardSpacing = isMobile ? Math.min(carouselStage.clientWidth * 0.38, 145) : Math.min(carouselStage.clientWidth * 0.20, 248);

        carouselCards.forEach((card, index) => {
            let distance = (index - activeIndex + totalCards) % totalCards;

            if (distance > totalCards / 2) {
                distance -= totalCards;
            }

            const depth = Math.abs(distance);
            const isVisible = depth <= (isMobile ? 2 : 3);
            const isActive = distance === 0;

            const translateX = distance * cardSpacing * direction;
            const scale = Math.max(0.57, 1 - depth * 0.14);
            const rotateY = distance * -11 * direction;
            const translateY = depth * 12;

            card.style.transform = `
                translate(-50%, -50%)
                translateX(${translateX}px)
                translateY(${translateY}px)
                rotateY(${rotateY}deg)
                scale(${scale})
            `;

            card.style.zIndex = totalCards - depth;
            card.style.opacity = isVisible ? Math.max(0.35, 1 - depth * 0.22) : 0;
            card.style.filter = isActive ? "none" : `brightness(${Math.max(0.42, 1 - depth * 0.17)})`;
            card.style.visibility = isVisible ? "visible" : "hidden";
            card.style.pointerEvents = isVisible ? "auto" : "none";
            card.tabIndex = isActive ? 0 : -1;
            if (isActive) card.setAttribute("aria-current", "true");
            else card.removeAttribute("aria-current");

            card.classList.toggle("isActive", isActive);
        });
        const counter = document.getElementById("cityCarouselCounter");
        if (counter) counter.textContent = `${String(activeIndex + 1).padStart(2, "0")} / ${String(totalCards).padStart(2, "0")}`;
    }

   function moveCarousel(direction) {
    activeIndex = (
        activeIndex + direction + carouselCards.length
    ) % carouselCards.length;

    updateCarousel();
}

const cityPrevBtn = document.getElementById("cityPrevBtn");
const cityNextBtn = document.getElementById("cityNextBtn");
cityPrevBtn.textContent = direction === -1 ? "→" : "←";
cityNextBtn.textContent = direction === -1 ? "←" : "→";

cityPrevBtn.addEventListener("click", () => {
    moveCarousel(-1);
});

cityNextBtn.addEventListener("click", () => {
    moveCarousel(1);
});

    carouselCards.forEach((card, index) => {
        card.addEventListener("click", (event) => {
            if (index !== activeIndex) {
                event.preventDefault();
                activeIndex = index;
                updateCarousel();
            }
        });
    });

    carouselStage.addEventListener("keydown", (event) => {
        if (event.key === "ArrowRight") {
            event.preventDefault();
            moveCarousel(direction);
        }

        if (event.key === "ArrowLeft") {
            event.preventDefault();
            moveCarousel(-direction);
        }
    });

    carouselStage.addEventListener("touchstart", (event) => {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });

    carouselStage.addEventListener("touchend", (event) => {
        const touchEndX = event.changedTouches[0].screenX;
        const difference = touchStartX - touchEndX;

        if (Math.abs(difference) > 50) {
            moveCarousel((difference > 0 ? 1 : -1) * direction);
        }
    }, { passive: true });

    window.addEventListener("resize", () => {
        if (resizeFrame !== null) return;

        resizeFrame = window.requestAnimationFrame(() => {
            resizeFrame = null;
            updateCarousel();
        });
    });

    updateCarousel();
}
