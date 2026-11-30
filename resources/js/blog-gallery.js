/**
 * Galleria immagini nella pagina dell'articolo (blog/show).
 * Lightbox su <dialog> nativo: focus trap e Esc gestiti dal browser,
 * frecce ←/→, swipe su touch, ritorno del focus alla miniatura alla chiusura.
 */

const SWIPE_THRESHOLD = 50;

const initGallery = (root) => {
    const thumbs = [...root.querySelectorAll("[data-gallery-index]")];
    const dialog = root.querySelector("[data-lightbox]");

    if (!thumbs.length || !dialog || typeof dialog.showModal !== "function") {
        return;
    }

    const image = dialog.querySelector("[data-lightbox-image]");
    const caption = dialog.querySelector("[data-lightbox-caption]");
    const counter = dialog.querySelector("[data-lightbox-counter]");
    const stage = dialog.querySelector("[data-lightbox-stage]");
    const total = thumbs.length;

    let current = 0;
    let opener = null;

    const preload = (index) => {
        const thumb = thumbs[(index + total) % total];
        const img = new Image();
        img.src = thumb.dataset.full;
    };

    const show = (index) => {
        current = (index + total) % total;
        const thumb = thumbs[current];

        image.classList.add("is-loading");
        image.onload = () => image.classList.remove("is-loading");
        image.src = thumb.dataset.full;
        image.alt = thumb.dataset.alt || "";

        const text = thumb.dataset.caption || "";
        caption.textContent = text;
        caption.hidden = text === "";

        counter.textContent = `${current + 1} / ${total}`;

        if (total > 1) {
            preload(current + 1);
            preload(current - 1);
        }
    };

    const open = (index, trigger) => {
        opener = trigger;
        show(index);
        document.documentElement.classList.add("blog-lightbox-open");
        dialog.showModal();
    };

    const close = () => {
        if (dialog.open) {
            dialog.close();
        }
    };

    thumbs.forEach((thumb, index) => {
        thumb.addEventListener("click", () => open(index, thumb));
    });

    dialog.querySelector("[data-lightbox-close]")?.addEventListener("click", close);
    dialog.querySelector("[data-lightbox-prev]")?.addEventListener("click", () => show(current - 1));
    dialog.querySelector("[data-lightbox-next]")?.addEventListener("click", () => show(current + 1));

    // Esc chiude nativamente il <dialog> ed emette "close"
    dialog.addEventListener("close", () => {
        document.documentElement.classList.remove("blog-lightbox-open");
        image.removeAttribute("src");
        opener?.focus();
    });

    dialog.addEventListener("keydown", (event) => {
        if (total < 2) {
            return;
        }
        if (event.key === "ArrowLeft") {
            event.preventDefault();
            show(current - 1);
        } else if (event.key === "ArrowRight") {
            event.preventDefault();
            show(current + 1);
        }
    });

    // Clic sullo sfondo (fuori da immagine e pulsanti) chiude la lightbox
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog || event.target === stage) {
            close();
        }
    });

    // Swipe orizzontale su dispositivi touch
    let touchStartX = null;
    let touchStartY = null;

    stage.addEventListener(
        "touchstart",
        (event) => {
            if (event.touches.length !== 1) {
                touchStartX = null;
                return;
            }
            touchStartX = event.touches[0].clientX;
            touchStartY = event.touches[0].clientY;
        },
        { passive: true },
    );

    stage.addEventListener(
        "touchend",
        (event) => {
            if (touchStartX === null || total < 2) {
                return;
            }
            const deltaX = event.changedTouches[0].clientX - touchStartX;
            const deltaY = event.changedTouches[0].clientY - touchStartY;
            touchStartX = null;

            if (Math.abs(deltaX) > SWIPE_THRESHOLD && Math.abs(deltaX) > Math.abs(deltaY)) {
                show(deltaX < 0 ? current + 1 : current - 1);
            }
        },
        { passive: true },
    );
};

export const initBlogGalleries = () => {
    document.querySelectorAll("[data-blog-gallery]").forEach(initGallery);
};
