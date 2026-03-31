<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MenuPizzeriaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

// Route multilingua con prefisso lingua nell'URL (/it/contatti, /en/contatti, ecc.)
// Ogni lingua ha il proprio URL permanente per SEO internazionale.
Route::prefix('{locale}')
    ->where(['locale' => 'it|en|es|fr|de'])
    ->group(function () {
        Route::get('/', [PublicController::class, 'home'])->name('localized.home');
        Route::get('/contatti', [PublicController::class, 'contatti'])->name('localized.contatti');
        Route::get('/camere', [PublicController::class, 'stanze'])->name('localized.stanze');
        Route::get('/ristorazione', [PublicController::class, 'ristorazione'])->name('localized.ristorazione');
        Route::get('/menu_domenicale', [ArticleController::class, 'index'])->name('localized.menu_domenicale');
        Route::get('/esperienze', [PublicController::class, 'esperienze'])->name('localized.esperienze');
        Route::get('/eventi', [PublicController::class, 'eventi'])->name('localized.eventi');
        Route::get('/wine_tour', [PublicController::class, 'winetour'])->name('localized.winetour');
        Route::get('/corso_pizzeria', [PublicController::class, 'corso_pizzeria'])->name('localized.corso_pizzeria');
        Route::get('/corso_cucina', [PublicController::class, 'corso_cucina'])->name('localized.corso_cucina');
        Route::get('/blog', [PostController::class, 'index'])->name('localized.blog.index');
        Route::get('/blog/articolo/{blog:slug}', [PostController::class, 'show'])->name('localized.blog.show');
    });

// Serve uploaded files from storage without requiring a symlink
Route::get('/uploads/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(403);
    }
    $fullPath = storage_path('app/public/' . $path);
    if (!is_file($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('uploads.serve');

// Redirect root al locale di default (italiano)
Route::get('/', fn() => redirect('/it', 301))->name("home");
Route::get('/sitemap.xml', function () {
    $today = now()->toDateString();
    $supportedLocales = ['it', 'en', 'es', 'fr', 'de'];

    // Pagine statiche con percorso relativo
    $baseUrls = [
        ['path' => '', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['path' => 'contatti', 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.6'],
        ['path' => 'camere', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['path' => 'ristorazione', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['path' => 'menu_domenicale', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.7'],
        ['path' => 'esperienze', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['path' => 'eventi', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['path' => 'wine_tour', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['path' => 'corso_pizzeria', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['path' => 'corso_cucina', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['path' => 'blog', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.7'],
    ];

    // Articoli del blog
    $posts = Post::query()->select(['slug', 'updated_at'])->get();
    foreach ($posts as $post) {
        $baseUrls[] = [
            'path' => 'blog/articolo/' . $post->slug,
            'lastmod' => optional($post->updated_at)->toDateString() ?? $today,
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

    foreach ($baseUrls as $baseUrl) {
        foreach ($supportedLocales as $locale) {
            $loc = $baseUrl['path'] ? url($locale . '/' . $baseUrl['path']) : url($locale);

            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>';

            // Tag hreflang per tutte le lingue (compresa la corrente)
            foreach ($supportedLocales as $altLocale) {
                $altHref = $baseUrl['path'] ? url($altLocale . '/' . $baseUrl['path']) : url($altLocale);
                $xml .= '<xhtml:link rel="alternate" hreflang="' . $altLocale . '" href="' . htmlspecialchars($altHref, ENT_XML1) . '"/>';
            }
            // x-default punta alla versione italiana
            $defaultHref = $baseUrl['path'] ? url('it/' . $baseUrl['path']) : url('it');
            $xml .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($defaultHref, ENT_XML1) . '"/>';

            $xml .= '<lastmod>' . htmlspecialchars($baseUrl['lastmod'], ENT_XML1) . '</lastmod>';
            $xml .= '<changefreq>' . htmlspecialchars($baseUrl['changefreq'], ENT_XML1) . '</changefreq>';
            $xml .= '<priority>' . htmlspecialchars($baseUrl['priority'], ENT_XML1) . '</priority>';
            $xml .= '</url>';
        }
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

// Redirect delle rotte senza prefisso lingua → versione localizzata (301 per SEO)
Route::get('/contatti', fn() => redirect('/it/contatti', 301))->name("contatti");
Route::post('/contatti/invio', [ContactController::class, 'send'])->name('contact.send');
Route::get('/camere', fn() => redirect('/it/camere', 301))->name("stanze");
Route::get('/ristorazione', fn() => redirect('/it/ristorazione', 301))->name("ristorazione");

// Redirect vecchi URL per SEO
Route::get('/pizzeria', fn() => redirect('/it/ristorazione', 301))->name('pizzeria');
Route::get('/ristorante', fn() => redirect('/it/ristorazione', 301))->name('ristorante');

Route::get('/menu_domenicale', fn() => redirect('/it/menu_domenicale', 301))->name('menu_domenicale');
Route::get('/esperienze', fn() => redirect('/it/esperienze', 301))->name("esperienze");
Route::get('/eventi', fn() => redirect('/it/eventi', 301))->name("eventi");
Route::get('/wine_tour', fn() => redirect('/it/wine_tour', 301))->name("winetour");
Route::get('/corso_pizzeria', fn() => redirect('/it/corso_pizzeria', 301))->name("corso_pizzeria");
Route::get('/corso_cucina', fn() => redirect('/it/corso_cucina', 301))->name("corso_cucina");
Route::get('/blog', fn() => redirect('/it/blog', 301))->name('blog.index');
Route::get('/blog/articolo/{blog:slug}', fn($blog) => redirect('/it/blog/articolo/' . (is_string($blog) ? $blog : $blog->slug), 301))->name('blog.show');



// Rotta registrazione per uri segreta:
Route::get('/area-segreta-registrazione-123', function () {
    return view('auth.register');
})->name('register.secret');
Route::post('/area-segreta-registrazione-123', [Laravel\Fortify\Http\Controllers\RegisteredUserController::class, 'store'])->name('register.secret.store');


// Rotte protette (bisogna essere loggati)
Route::middleware(['auth'])->group(function () {
    Route::get('/menu_domenicale/modifica', [ArticleController::class, 'edit'])->name('menu.edit');
    Route::put('/menu_domenicale/aggiorna', [ArticleController::class, 'update'])->name('menu.update');
});


//ROTTE PER IL BLOG

// Rotte PROTETTE (Solo chi è loggato con Fortify può creare, modificare o eliminare)
Route::middleware(['auth'])->group(function () {
    Route::get('/blog/crea', [PostController::class, 'create'])->name('blog.create');
    Route::post('/blog/salva', [PostController::class, 'store'])->name('blog.store');
    Route::get('/blog/modifica/{blog:slug}', [PostController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/aggiorna/{blog:slug}', [PostController::class, 'update'])->name('blog.update');
    Route::delete('/blog/elimina/{blog:slug}', [PostController::class, 'destroy'])->name('blog.destroy');
});

//ROTTE PIZZERIA

// Area riservata (Admin) - protetta dal middleware di Fortify
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/menu-pizzeria/edit', [MenuPizzeriaController::class, 'edit'])->name('menu_pizzeria_edit');
    Route::post('/admin/menu-pizzeria/update', [MenuPizzeriaController::class, 'update'])->name('menu_pizzeria_update');
});

Route::get('/Apri-Menu-PDF', function () {
    $menu = \App\Models\MenuPizzeria::first();
    if ($menu) {
        return redirect(route('uploads.serve', $menu->pdf_path));
    }
    return redirect()->back()->with('error', 'Menu non trovato');
})->name('apri_menu_diretto');

use Illuminate\Support\Facades\Artisan;

// Admin: crea il symlink public/storage -> storage/app/public
Route::get('/admin/crea-storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage link creato! ' . Artisan::output();
})->middleware('auth')->name('admin.storage_link');
