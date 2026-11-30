import { initGalleryManagers } from "./blog-gallery-admin";

const onReady = (callback) => {
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", callback, { once: true });
        return;
    }

    callback();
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

const scheduleIdleTask = (callback, timeout = 1800) => {
    if (typeof window.requestIdleCallback === "function") {
        window.requestIdleCallback(() => callback(), { timeout });
        return;
    }

    window.setTimeout(callback, Math.min(timeout, 1200));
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
    initDeferredEditor();
    initGalleryManagers();
});
