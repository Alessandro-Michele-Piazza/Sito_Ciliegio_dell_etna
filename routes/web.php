<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FestivityController;
use App\Http\Controllers\MenuPizzeriaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicController;
use App\Models\Festivity;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route multilingua con URL tradotti per ogni lingua.
// Es: /it/contatti, /en/contact, /es/contactos, /fr/contact, /de/kontakt
$supportedLocales = ['it', 'en', 'es', 'fr', 'de'];
$routeSlugs = config('route_slugs');

// Mappa delle route: nome interno => [controller, metodo]
$routeMap = [
    'home'            => [[PublicController::class, 'home'], null],
    'contatti'        => [[PublicController::class, 'contatti'], null],
    'stanze'          => [[PublicController::class, 'stanze'], null],
    'festivita'       => [[FestivityController::class, 'index'], null],
    'ristorazione'    => [[PublicController::class, 'ristorazione'], null],
    'menu_domenicale' => [[ArticleController::class, 'index'], null],
    'esperienze'      => [[PublicController::class, 'esperienze'], null],
    'eventi'          => [[PublicController::class, 'eventi'], null],
    'winetour'        => [[PublicController::class, 'winetour'], null],
    'corso_pizzeria'  => [[PublicController::class, 'corso_pizzeria'], null],
    'corso_cucina'    => [[PublicController::class, 'corso_cucina'], null],
    'blog.index'      => [[PostController::class, 'index'], null],
    'blog.show'       => [[PostController::class, 'show'], 'blog:slug'],
];

foreach ($supportedLocales as $locale) {
    Route::prefix($locale)->group(function () use ($locale, $routeSlugs, $routeMap) {
        // Homepage
        Route::get('/', $routeMap['home'][0])->name("localized.{$locale}.home");

        // Pagine statiche con slug tradotti
        foreach ($routeSlugs[$locale] as $routeName => $slug) {
            if ($routeName === 'blog.show') {
                // Rotta con parametro dinamico
                $path = '/' . str_replace('{blog}', '{blog:slug}', $slug);
                Route::get($path, $routeMap[$routeName][0])->name("localized.{$locale}.{$routeName}");
            } else {
                Route::get('/' . $slug, $routeMap[$routeName][0])->name("localized.{$locale}.{$routeName}");
            }
        }
    });
}

// Serve uploaded files from storage without requiring a symlink
Route::get('/uploads/{path}', function (Request $request, string $path) {
    if (str_contains($path, '..')) {
        abort(403);
    }

    $fullPath = storage_path('app/public/' . $path);
    if (!is_file($fullPath)) {
        abort(404);
    }

    $lastModified = filemtime($fullPath) ?: time();
    $etag = '"' . md5($fullPath . '|' . filesize($fullPath) . '|' . $lastModified) . '"';
    $lastModifiedHttp = gmdate('D, d M Y H:i:s', $lastModified) . ' GMT';

    $headers = [
        'Cache-Control' => 'public, max-age=31536000, immutable',
        'ETag' => $etag,
        'Last-Modified' => $lastModifiedHttp,
        'Vary' => 'Accept-Encoding',
    ];

    if ($request->headers->get('If-None-Match') === $etag) {
        return response('', 304, $headers);
    }

    $ifModifiedSince = $request->headers->get('If-Modified-Since');
    if ($ifModifiedSince && strtotime($ifModifiedSince) >= $lastModified) {
        return response('', 304, $headers);
    }

    return response()->file($fullPath, $headers);
})->where('path', '.*')->name('uploads.serve');

// Redirect root al locale di default (italiano)
Route::get('/', fn() => redirect('/it', 301))->name("home");
Route::get('/sitemap.xml', function () {
    $today = now()->toDateString();
    $supportedLocales = ['it', 'en', 'es', 'fr', 'de'];
    $routeSlugs = config('route_slugs');

    // Route names con metadata SEO
    $routeEntries = [
        ['name' => 'home',            'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '1.0'],
        ['name' => 'contatti',        'lastmod' => $today, 'changefreq' => 'yearly',  'priority' => '0.6'],
        ['name' => 'stanze',          'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['name' => 'festivita',       'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.6', 'enabled' => Festivity::hasVisible()],
        ['name' => 'ristorazione',    'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['name' => 'menu_domenicale', 'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.7'],
        ['name' => 'esperienze',      'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['name' => 'eventi',          'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['name' => 'winetour',        'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['name' => 'corso_pizzeria',  'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['name' => 'corso_cucina',    'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['name' => 'blog.index',      'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.7'],
    ];

    // Articoli del blog
    $posts = Post::query()->select(['slug', 'updated_at'])->get();
    foreach ($posts as $post) {
        $routeEntries[] = [
            'name'       => 'blog.show',
            'params'     => ['blog' => $post->slug],
            'lastmod'    => optional($post->updated_at)->toDateString() ?? $today,
            'changefreq' => 'monthly',
            'priority'   => '0.6',
        ];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

    foreach ($routeEntries as $entry) {
        // Pagine nascoste quando non hanno contenuti (es. Festività senza immagini)
        if (($entry['enabled'] ?? true) === false) continue;
        $params = $entry['params'] ?? [];
        foreach ($supportedLocales as $locale) {
            $routeName = "localized.{$locale}.{$entry['name']}";
            if (!\Illuminate\Support\Facades\Route::has($routeName)) continue;
            $loc = route($routeName, $params);

            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>';

            // Tag hreflang per tutte le lingue
            foreach ($supportedLocales as $altLocale) {
                $altRouteName = "localized.{$altLocale}.{$entry['name']}";
                if (!\Illuminate\Support\Facades\Route::has($altRouteName)) continue;
                $altHref = route($altRouteName, $params);
                $xml .= '<xhtml:link rel="alternate" hreflang="' . $altLocale . '" href="' . htmlspecialchars($altHref, ENT_XML1) . '"/>';
            }
            // x-default punta alla versione italiana
            $defaultRouteName = "localized.it.{$entry['name']}";
            if (\Illuminate\Support\Facades\Route::has($defaultRouteName)) {
                $defaultHref = route($defaultRouteName, $params);
                $xml .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($defaultHref, ENT_XML1) . '"/>';
            }

            $xml .= '<lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1) . '</lastmod>';
            $xml .= '<changefreq>' . htmlspecialchars($entry['changefreq'], ENT_XML1) . '</changefreq>';
            $xml .= '<priority>' . htmlspecialchars($entry['priority'], ENT_XML1) . '</priority>';
            $xml .= '</url>';
        }
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

// Redirect delle rotte senza prefisso lingua → versione italiana (301 per SEO)
Route::get('/contatti', fn() => redirect('/it/contatti', 301))->name("contatti");
Route::post('/contatti/invio', [ContactController::class, 'send'])->name('contact.send');
Route::get('/camere', fn() => redirect('/it/camere', 301))->name("stanze");
Route::get('/festivita', fn() => redirect('/it/festivita', 301))->name('festivita');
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

//ROTTE FESTIVITÀ

// Area riservata (Admin): caricamento, modifica ed eliminazione delle coppie di immagini
Route::middleware(['auth'])->group(function () {
    // Pannello di gestione (raggiungibile dal pulsante flottante nella pagina Festività)
    Route::get('/admin/festivita', [FestivityController::class, 'edit'])->name('festivita.edit');
    // Salvataggio globale: nuova festività + modifiche a tutte quelle esistenti
    Route::put('/admin/festivita', [FestivityController::class, 'save'])->name('festivita.save');
    Route::delete('/admin/festivita/{festivity}', [FestivityController::class, 'destroy'])->name('festivita.destroy');
    Route::delete('/admin/festivita/{festivity}/immagine/{side}', [FestivityController::class, 'destroyImage'])
        ->whereIn('side', ['left', 'right'])
        ->name('festivita.destroy_image');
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

// Admin (TEMPORANEA): esegue le migrazioni in sospeso sul server senza terminale.
// Da rimuovere dopo l'uso.
Route::get('/admin/esegui-migrazioni', function () {
    Artisan::call('migrate', ['--force' => true]);
    $output = Artisan::output();
    Artisan::call('optimize:clear');

    return response('<pre>' . e($output) . "\nMigrazioni completate.</pre>");
})->middleware('auth')->name('admin.migrate');
