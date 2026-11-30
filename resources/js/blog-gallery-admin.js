/**
 * Gestione della galleria immagini nei form di creazione/modifica articolo.
 *
 * - le immagini selezionate restano in memoria (anteprima con URL blob) finché
 *   il form non viene inviato: solo allora vengono messe nell'input "gallery[]";
 * - riordino con drag & drop (maniglia) o con i pulsanti su/giù (tastiera, touch);
 * - all'invio compila "gallery_order" (e<ID> = esistente, n<indice> = nuova)
 *   e i nomi "gallery_captions[i]" delle didascalie delle nuove immagini.
 * Il server (App\Services\PostGallery) rifà comunque tutte le validazioni.
 */

let managerCount = 0;

const initManager = (root) => {
    const input = root.querySelector("[data-gallery-input]");
    const list = root.querySelector("[data-gallery-list]");
    const orderInput = root.querySelector("[data-gallery-order]");
    const removedBox = root.querySelector("[data-gallery-removed]");
    const template = root.querySelector("[data-gallery-template]");
    const feedback = root.querySelector("[data-gallery-feedback]");
    const counter = root.querySelector("[data-gallery-count]");
    const announcer = root.querySelector("[data-gallery-announcer]");
    const form = root.closest("form");

    if (!input || !list || !orderInput || !template || !form) {
        return;
    }

    const maxImages = Number(root.dataset.maxImages) || 20;
    const maxSize = Number(root.dataset.maxSize) || 5 * 1024 * 1024;
    const maxSizeLabel = root.dataset.maxSizeLabel || "5 MB";
    const allowedTypes = (root.dataset.mimes || "").split(",").filter(Boolean);
    const managerId = ++managerCount;

    const pending = new Map(); // token -> File
    const objectUrls = new Map(); // token -> blob URL
    let nextKey = 0;

    const items = () => [...list.querySelectorAll(":scope > [data-token]")];

    const announce = (message) => {
        if (announcer) {
            announcer.textContent = message;
        }
    };

    const refresh = () => {
        const all = items();
        if (counter) {
            counter.textContent = String(all.length);
        }
        all.forEach((item, index) => {
            const up = item.querySelector('[data-gallery-move="up"]');
            const down = item.querySelector('[data-gallery-move="down"]');
            if (up) up.disabled = index === 0;
            if (down) down.disabled = index === all.length - 1;
        });
    };

    const addFiles = (files) => {
        const errors = [];

        files.forEach((file) => {
            if (items().length >= maxImages) {
                errors.push(`Limite di ${maxImages} immagini raggiunto: "${file.name}" non aggiunta.`);
                return;
            }
            if (allowedTypes.length && !allowedTypes.includes(file.type)) {
                errors.push(`"${file.name}" non è in un formato ammesso.`);
                return;
            }
            if (file.size > maxSize) {
                errors.push(`"${file.name}" supera ${maxSizeLabel}.`);
                return;
            }

            const token = `p${nextKey++}`;
            const url = URL.createObjectURL(file);
            pending.set(token, file);
            objectUrls.set(token, url);

            const item = template.content.firstElementChild.cloneNode(true);
            item.dataset.token = token;

            const img = item.querySelector("img");
            img.src = url;

            const captionId = `gallery-caption-${managerId}-${token}`;
            const caption = item.querySelector("[data-gallery-caption]");
            const label = item.querySelector("[data-gallery-caption-label]");
            caption.id = captionId;
            label.htmlFor = captionId;
            label.textContent = `Didascalia per ${file.name}`;

            list.append(item);
        });

        if (feedback) {
            feedback.textContent = errors.join(" ");
        }
        refresh();
    };

    const removeItem = (item) => {
        const token = item.dataset.token;
        const all = items();
        const index = all.indexOf(item);
        const focusTarget = all[index + 1] || all[index - 1];

        if (pending.has(token)) {
            pending.delete(token);
            URL.revokeObjectURL(objectUrls.get(token));
            objectUrls.delete(token);
        } else if (token.startsWith("e")) {
            const hidden = document.createElement("input");
            hidden.type = "hidden";
            hidden.name = "gallery_remove[]";
            hidden.value = token.slice(1);
            removedBox.append(hidden);
        }

        item.remove();
        refresh();
        announce("Immagine rimossa.");

        (focusTarget?.querySelector("[data-gallery-remove]") || input).focus();
    };

    const moveItem = (item, direction, button) => {
        if (direction === "up" && item.previousElementSibling) {
            list.insertBefore(item, item.previousElementSibling);
        } else if (direction === "down" && item.nextElementSibling) {
            list.insertBefore(item.nextElementSibling, item);
        } else {
            return;
        }

        refresh();
        const all = items();
        announce(`Immagine spostata in posizione ${all.indexOf(item) + 1} di ${all.length}.`);

        // Se il pulsante è diventato disabilitato, sposta il focus sull'altro
        const target = button.disabled
            ? item.querySelector(`[data-gallery-move="${direction === "up" ? "down" : "up"}"]`)
            : button;
        target?.focus();
    };

    input.addEventListener("change", () => {
        addFiles([...input.files]);
        input.value = "";
    });

    list.addEventListener("click", (event) => {
        const button = event.target.closest("button");
        const item = button?.closest("[data-token]");
        if (!button || !item || !list.contains(item)) {
            return;
        }

        if (button.matches("[data-gallery-remove]")) {
            removeItem(item);
        } else if (button.matches("[data-gallery-move]")) {
            moveItem(item, button.dataset.galleryMove, button);
        }
    });

    // ── Drag & drop (attivo solo afferrando la maniglia, per non disturbare i campi testo)
    let dragged = null;

    list.addEventListener("pointerdown", (event) => {
        const handle = event.target.closest("[data-gallery-handle]");
        if (handle) {
            handle.closest("[data-token]").draggable = true;
        }
    });

    list.addEventListener("dragstart", (event) => {
        dragged = event.target.closest?.("[data-token]") || null;
        if (!dragged) {
            return;
        }
        dragged.classList.add("is-dragging");
        event.dataTransfer.effectAllowed = "move";
        event.dataTransfer.setData("text/plain", dragged.dataset.token);
    });

    list.addEventListener("dragover", (event) => {
        if (!dragged) {
            return;
        }
        event.preventDefault();
        const target = event.target.closest("[data-token]");
        if (!target || target === dragged) {
            return;
        }
        const rect = target.getBoundingClientRect();
        const after = event.clientY - rect.top > rect.height / 2;
        list.insertBefore(dragged, after ? target.nextElementSibling : target);
    });

    list.addEventListener("drop", (event) => {
        if (dragged) {
            event.preventDefault();
        }
    });

    list.addEventListener("dragend", () => {
        if (!dragged) {
            return;
        }
        dragged.classList.remove("is-dragging");
        dragged.draggable = false;
        dragged = null;
        refresh();
    });

    // ── Invio: costruisce l'elenco dei file nell'ordine e l'ordine finale
    form.addEventListener("submit", () => {
        const transfer = new DataTransfer();
        const order = [];

        items().forEach((item) => {
            const token = item.dataset.token;
            const file = pending.get(token);

            if (file) {
                const index = transfer.items.length;
                transfer.items.add(file);
                item.querySelector("[data-gallery-caption]").name = `gallery_captions[${index}]`;
                order.push(`n${index}`);
            } else {
                order.push(token);
            }
        });

        input.files = transfer.files;
        orderInput.value = order.join(",");
    });

    refresh();
};

export const initGalleryManagers = () => {
    document.querySelectorAll("[data-gallery-manager]").forEach(initManager);
};
