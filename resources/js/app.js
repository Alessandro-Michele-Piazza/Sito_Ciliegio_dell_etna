import Alert from "bootstrap/js/dist/alert";
import Carousel from "bootstrap/js/dist/carousel";
import Offcanvas from "bootstrap/js/dist/offcanvas";

void Alert;
void Carousel;
void Offcanvas;

const onReady = (callback) => {
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", callback, { once: true });
        return;
    }

    callback();
};

const scheduleIdleTask = (callback, timeout = 1200) => {
    if (typeof window.requestIdleCallback === "function") {
        window.requestIdleCallback(() => callback(), { timeout });
        return;
    }

    window.setTimeout(callback, Math.min(timeout, 1000));
};

const onFirstInteraction = (callback) => {
    let called = false;
    const run = () => {
        if (called) {
            return;
        }

        called = true;
        callback();
    };

    window.addEventListener("pointerdown", run, { once: true, passive: true });
    window.addEventListener("touchstart", run, { once: true, passive: true });
    window.addEventListener("scroll", run, { once: true, passive: true });
    window.addEventListener("keydown", run, { once: true });
};

const observeWhenNearViewport = (element, callback, rootMargin = "250px") => {
    if (!element) {
        return;
    }

    if (typeof window.IntersectionObserver !== "function") {
        callback();
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) {
                return;
            }

            observer.disconnect();
            callback();
        },
        { rootMargin },
    );

    observer.observe(element);
};

const loadExternalScriptOnce = (id, src) => {
    const existing = document.getElementById(id);
    if (existing) {
        return Promise.resolve();
    }

    const existingBySource = document.querySelector(`script[src*="${src}"]`);
    if (existingBySource) {
        return Promise.resolve();
    }

    return new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.id = id;
        script.src = src;
        script.async = true;
        script.defer = true;
        script.onload = () => resolve();
        script.onerror = () => reject(new Error(`Unable to load script: ${src}`));
        document.head.appendChild(script);
    });
};

const createRunOnce = (callback) => {
    let hasRun = false;

    return () => {
        if (hasRun) {
            return;
        }

        hasRun = true;
        callback();
    };
};

const initNavbarScroll = () => {
    const navbar = document.getElementById("navbar");
    if (!navbar) {
        return;
    }

    let scrollTicking = false;

    window.addEventListener(
        "scroll",
        () => {
            if (scrollTicking) {
                return;
            }

            scrollTicking = true;
            window.requestAnimationFrame(() => {
                navbar.classList.toggle("navbar-scrolled", window.scrollY > 50);
                scrollTicking = false;
            });
        },
        { passive: true },
    );
};

const initOffcanvasBodyLock = () => {
    const navbar = document.getElementById("navbar");
    const navbarOffcanvas = document.getElementById("navbarOffcanvas");
    const navbarRight = document.querySelector(".navbar-right");

    if (!navbar || !navbarOffcanvas) {
        return;
    }

    let lastScrollY = 0;

    navbarOffcanvas.addEventListener("shown.bs.offcanvas", () => {
        navbar.classList.add("navbar-offcanvas-open");

        if (navbarRight) {
            navbarRight.setAttribute("aria-hidden", "true");
        }

        lastScrollY = window.scrollY || window.pageYOffset;
        document.body.style.position = "fixed";
        document.body.style.top = `-${lastScrollY}px`;
        document.body.style.left = "0";
        document.body.style.right = "0";
        document.body.style.width = "100%";
    });

    navbarOffcanvas.addEventListener("hidden.bs.offcanvas", () => {
        navbar.classList.remove("navbar-offcanvas-open");

        if (navbarRight) {
            navbarRight.removeAttribute("aria-hidden");
        }

        document.body.style.position = "";
        document.body.style.top = "";
        document.body.style.left = "";
        document.body.style.right = "";
        document.body.style.width = "";

        window.scrollTo(0, lastScrollY);
        lastScrollY = 0;
    });
};

const initPasswordToggles = () => {
    const attachToggle = (toggleId, inputId, iconId) => {
        const toggle = document.querySelector(toggleId);
        const input = document.querySelector(inputId);
        const icon = document.querySelector(iconId);

        if (!toggle || !input || !icon) {
            return;
        }

        toggle.addEventListener("click", () => {
            const type = input.getAttribute("type") === "password" ? "text" : "password";
            input.setAttribute("type", type);
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        });
    };

    attachToggle("#togglePassword", "#password", "#eyeIcon");
    attachToggle("#toggleConfirmPassword", "#password_confirmation", "#eyeIconConfirm");
};

const initDeleteConfirm = () => {
    document.querySelectorAll("[data-confirm]").forEach((button) => {
        button.addEventListener("click", (event) => {
            if (!confirm(button.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
};

const initLogoutLink = () => {
    const logoutLink = document.getElementById("logout-link");
    const logoutForm = document.getElementById("form-logout");

    if (!logoutLink || !logoutForm) {
        return;
    }

    logoutLink.addEventListener("click", (event) => {
        event.preventDefault();
        logoutForm.submit();
    });
};

const initHeroVideoControl = () => {
    const heroVideo = document.getElementById("hero-video");
    const pauseButton = document.getElementById("hero-video-pause");

    if (!heroVideo || !pauseButton) {
        return;
    }

    const iconElement = pauseButton.querySelector("i");
    if (!iconElement) {
        return;
    }

    const pauseLabel = pauseButton.getAttribute("aria-label") || "Pause video";
    const playLabel = pauseButton.dataset.playLabel || "Play video";

    pauseButton.addEventListener("click", () => {
        if (heroVideo.paused) {
            heroVideo.play();
            iconElement.className = "fa-solid fa-pause";
            pauseButton.setAttribute("aria-label", pauseLabel);
            return;
        }

        heroVideo.pause();
        iconElement.className = "fa-solid fa-play";
        pauseButton.setAttribute("aria-label", playLabel);
    });
};

const loadAosIfNeeded = async () => {
    if (!document.querySelector("[data-aos]")) {
        return;
    }

    const [{ default: AOS }] = await Promise.all([
        import("aos"),
        import("aos/dist/aos.css"),
    ]);

    AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
    });
};

const initHomeSwiper = (Swiper) => {
    if (!document.querySelector(".mySwiper")) {
        return;
    }

    new Swiper(".mySwiper", {
        loop: true,
        centeredSlides: false,
        spaceBetween: 30,
        grabCursor: true,
        freeMode: true,
        slidesPerView: 1,
        navigation: {
            nextEl: "#button-next",
            prevEl: "#button-prev",
        },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
};

const initStanzeHeroSwiper = (Swiper) => {
    if (!document.querySelector("#sezione-carosello-1 .swiper-verticale-1")) {
        return;
    }

    new Swiper("#sezione-carosello-1 .swiper-verticale-1", {
        direction: "vertical",
        spaceBetween: 0,
        effect: "fade",
        fadeEffect: {
            crossFade: true,
        },
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        speed: 1300,
        allowTouchMove: false,
        simulateTouch: false,
        pagination: {
            el: "#sezione-carosello-1 .pag-verticale-1",
            clickable: true,
        },
    });
};

const initEventiSwipers = (Swiper) => {
    const eventiCards = document.getElementById("ciliegio-ev-swiper-container");
    if (eventiCards) {
        new Swiper("#ciliegio-ev-swiper-container", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: "#ciliegio-ev-swiper-next",
                prevEl: "#ciliegio-ev-swiper-prev",
            },
            pagination: {
                el: "#ciliegio-ev-swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            },
        });
    }

    const eventiSection = document.getElementById("eventi_section_coverflow_container");
    const eventiCoverflow = document.getElementById("eventi_swiper_principale");
    if (eventiSection && eventiCoverflow) {
        new Swiper("#eventi_swiper_principale", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            loop: true,
            coverflowEffect: {
                rotate: 40,
                stretch: 0,
                depth: 150,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: "#eventi_paginazione_bullets",
                clickable: true,
            },
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
        });
    }
};

const loadSwiperIfNeeded = async () => {
    const shouldLoadSwiper = document.querySelector(
        ".mySwiper, #sezione-carosello-1 .swiper-verticale-1, #ciliegio-ev-swiper-container, #eventi_swiper_principale",
    );

    if (!shouldLoadSwiper) {
        return;
    }

    const [{ default: Swiper }] = await Promise.all([
        import("swiper/bundle"),
        import("swiper/css/bundle"),
    ]);

    window.Swiper = Swiper;

    initHomeSwiper(Swiper);
    initStanzeHeroSwiper(Swiper);
    initEventiSwipers(Swiper);
};

const loadEditorIfNeeded = async () => {
    const editorInput = document.querySelector("#content");
    const editorElement = document.querySelector("#content-editor");

    if (!editorInput || !editorElement) {
        return;
    }

    const [{ default: ClassicEditor }] = await Promise.all([
        import("@ckeditor/ckeditor5-build-classic"),
    ]);

    ClassicEditor.create(editorElement, {
        toolbar: [
            "heading",
            "|",
            "bold",
            "italic",
            "link",
            "bulletedList",
            "numberedList",
            "blockQuote",
            "undo",
            "redo",
        ],
    })
        .then((editor) => {
            editor.setData(editorInput.value || "");
            editor.model.document.on("change:data", () => {
                editorInput.value = editor.getData();
            });
        })
        .catch((error) => {
            console.error("CKEditor initialization failed", error);
        });
};

const initDeferredRecaptcha = () => {
    const shouldLoadRecaptcha =
        document.body?.dataset.loadRecaptcha === "1" || Boolean(document.querySelector(".g-recaptcha"));

    if (!shouldLoadRecaptcha) {
        return;
    }

    const recaptchaElement = document.querySelector(".g-recaptcha");
    if (!recaptchaElement) {
        return;
    }

    const locale = document.body?.dataset.recaptchaLocale || document.documentElement.lang || "it";
    const recaptchaSource = `https://www.google.com/recaptcha/api.js?hl=${encodeURIComponent(locale)}`;
    const startRecaptchaLoad = createRunOnce(() => {
        void loadExternalScriptOnce("recaptcha-api-script", recaptchaSource).catch((error) => {
            console.warn(error);
        });
    });

    const recaptchaForm = recaptchaElement.closest("form");
    if (recaptchaForm) {
        recaptchaForm.addEventListener("focusin", startRecaptchaLoad, { once: true });
        recaptchaForm.addEventListener("pointerdown", startRecaptchaLoad, {
            once: true,
            passive: true,
        });
        recaptchaForm.addEventListener("submit", startRecaptchaLoad, { once: true });
    }

    observeWhenNearViewport(recaptchaElement, startRecaptchaLoad, "280px");
    onFirstInteraction(startRecaptchaLoad);
};

const initDeferredGoogleMaps = () => {
    const mapIframes = document.querySelectorAll("iframe[data-map-src]");
    if (!mapIframes.length) {
        return;
    }

    mapIframes.forEach((iframe) => {
        const loadMap = createRunOnce(() => {
            const mapSource = iframe.dataset.mapSrc;
            if (!mapSource) {
                return;
            }

            iframe.src = mapSource;
            iframe.dataset.mapLoaded = "1";
        });

        observeWhenNearViewport(iframe, loadMap, "360px");

        const mapContainer = iframe.closest(".map-container") || iframe;
        mapContainer.addEventListener("pointerdown", loadMap, {
            once: true,
            passive: true,
        });
        mapContainer.addEventListener("touchstart", loadMap, {
            once: true,
            passive: true,
        });
        mapContainer.addEventListener("mouseenter", loadMap, {
            once: true,
            passive: true,
        });
    });
};

const initDeferredVisualLibraries = () => {
    const runAos = createRunOnce(() => {
        void loadAosIfNeeded();
    });

    const runSwiper = createRunOnce(() => {
        void loadSwiperIfNeeded();
    });

    const aosElement = document.querySelector("[data-aos]");
    if (aosElement) {
        observeWhenNearViewport(aosElement, runAos, "220px");
        onFirstInteraction(runAos);
    }

    const swiperElement = document.querySelector(
        ".mySwiper, #sezione-carosello-1 .swiper-verticale-1, #ciliegio-ev-swiper-container, #eventi_swiper_principale",
    );
    if (swiperElement) {
        observeWhenNearViewport(swiperElement, runSwiper, "260px");
        onFirstInteraction(runSwiper);
    }
};

const initDeferredEditor = () => {
    const editorElement = document.querySelector("#content-editor");
    if (!editorElement) {
        return;
    }

    const runEditorLoad = createRunOnce(() => {
        void loadEditorIfNeeded();
    });

    editorElement.addEventListener("focusin", runEditorLoad, { once: true });
    editorElement.addEventListener("pointerdown", runEditorLoad, {
        once: true,
        passive: true,
    });
    scheduleIdleTask(runEditorLoad, 3200);
};

onReady(() => {
    initNavbarScroll();
    initOffcanvasBodyLock();
    initPasswordToggles();
    initDeferredRecaptcha();
    initDeferredGoogleMaps();
    initDeferredVisualLibraries();
    initDeferredEditor();

    scheduleIdleTask(() => {
        initDeleteConfirm();
        initLogoutLink();
        initHeroVideoControl();
    }, 900);
});
