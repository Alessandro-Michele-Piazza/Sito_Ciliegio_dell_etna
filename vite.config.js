import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/home.css",
                "resources/css/pages.css",
                "resources/js/app.js",
                "resources/js/admin-editor.js",
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes("@ckeditor/ckeditor5-build-classic")) {
                        return "editor";
                    }

                    if (id.includes("swiper") || id.includes("aos")) {
                        return "visual-libs";
                    }

                    if (id.includes("bootstrap/js/dist")) {
                        return "bootstrap-core";
                    }

                    return undefined;
                },
            },
        },
    },
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
