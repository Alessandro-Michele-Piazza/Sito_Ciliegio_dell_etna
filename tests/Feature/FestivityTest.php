<?php

use App\Models\Festivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->withoutVite();
});

afterEach(function () {
    Carbon::setTestNow();
});

function makeFestivity(array $attributes = []): Festivity
{
    static $n = 0;
    $n++;
    $left = "festivita/left{$n}.webp";
    $right = "festivita/right{$n}.webp";
    Storage::disk('public')->put($left, 'left');
    Storage::disk('public')->put($right, 'right');

    return Festivity::create(array_merge([
        'title' => "Festività di prova {$n}",
        'left_image' => $left,
        'right_image' => $right,
        'expires_on' => null,
    ], $attributes));
}

// ── Visibilità pubblica ─────────────────────────────

test('senza festività la pagina reindirizza i visitatori e la voce sparisce da sidebar e home', function () {
    $this->get('/it/festivita')->assertRedirect(localized_route('home'));

    $this->get('/it')
        ->assertOk()
        ->assertDontSee('/it/festivita', false)
        ->assertDontSee('Scopri le festività');
});

test('gli admin vedono pagina, voce della sidebar e sezione in home anche senza festività', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->get('/it/festivita')
        ->assertOk()
        ->assertSee(route('festivita.edit'), false)
        ->assertSee('GESTISCI FESTIVITÀ')
        ->assertDontSee('Nuova festività');

    $this->actingAs($admin)->get('/it')
        ->assertOk()
        ->assertSee('/it/festivita', false)
        ->assertSee('Scopri le festività')
        ->assertSee('Nessuna festività attiva');
});

test('le festività attive compaiono nel carosello, in sidebar e in home sopra il ristorante', function () {
    $festivity = makeFestivity();

    $this->get('/it/festivita')
        ->assertOk()
        ->assertSee('festivitaCarousel', false)
        ->assertSee($festivity->title)
        ->assertSee(route('uploads.serve', $festivity->left_image), false)
        ->assertSee(route('uploads.serve', $festivity->right_image), false)
        ->assertDontSee('GESTISCI FESTIVITÀ')
        ->assertDontSee(route('festivita.edit'), false);

    $home = $this->get('/it')->assertOk()->assertSee('Scopri le festività')
        ->assertSee('media/festivita_pc.webp', false)
        ->assertSee('media/festivita_tel.webp', false)
        ->assertDontSee('Nessuna festività attiva');
    $html = $home->getContent();
    expect(strpos($html, 'Scopri le festività'))->toBeLessThan(strpos($html, __('ui.esplora_la_nostra_cucina')));
});

test('in home la scacchiera mantiene l\'alternanza con la sezione festività', function () {
    $html = $this->get('/it')->getContent();
    preg_match_all('/div-scacchiera[^>]*data-aos="(fade-\w+)"/', $html, $without);

    makeFestivity();
    $html = $this->get('/it')->getContent();
    preg_match_all('/div-scacchiera[^>]*data-aos="(fade-\w+)"/', $html, $with);

    expect($without[1])->toBe(['fade-right', 'fade-left', 'fade-right'])
        ->and($with[1])->toBe(['fade-right', 'fade-left', 'fade-right', 'fade-left']);
});

test('le festività scadute non vengono mostrate nemmeno prima della pulizia', function () {
    Cache::put('festivities_purge_lock', true, 3600); // pulizia opportunistica già eseguita

    $expired = makeFestivity(['expires_on' => Carbon::now('Europe/Rome')->subDay()->toDateString()]);
    $today = makeFestivity(['expires_on' => Carbon::now('Europe/Rome')->toDateString()]);

    $this->get('/it/festivita')
        ->assertOk()
        ->assertDontSee(route('uploads.serve', $expired->left_image), false)
        ->assertSee(route('uploads.serve', $today->left_image), false);

    expect(Festivity::count())->toBe(2);
});

test('la pulizia elimina le festività scadute dal database e dallo storage', function () {
    $expired = makeFestivity(['expires_on' => Carbon::now('Europe/Rome')->subDays(2)->toDateString()]);
    $active = makeFestivity(['expires_on' => Carbon::now('Europe/Rome')->addDay()->toDateString()]);

    $this->artisan('festivita:pulisci')->assertSuccessful();

    expect(Festivity::find($expired->id))->toBeNull()
        ->and(Festivity::find($active->id))->not->toBeNull();
    Storage::disk('public')->assertMissing([$expired->left_image, $expired->right_image]);
    Storage::disk('public')->assertExists([$active->left_image, $active->right_image]);
});

test('la pulizia avviene anche durante le visite, senza scheduler', function () {
    $expired = makeFestivity(['expires_on' => Carbon::now('Europe/Rome')->subDay()->toDateString()]);

    $this->get('/it');

    expect(Festivity::find($expired->id))->toBeNull();
    Storage::disk('public')->assertMissing($expired->left_image);
});

// ── Gestione admin ──────────────────────────────────

test('l\'admin elimina una singola immagine e, se non ne restano, l\'intera festività', function () {
    $admin = User::factory()->create();
    $festivity = makeFestivity();
    $left = $festivity->left_image;
    $right = $festivity->right_image;

    $this->actingAs($admin)->delete(route('festivita.destroy_image', [$festivity, 'left']))->assertRedirect();

    $festivity->refresh();
    expect($festivity->left_image)->toBeNull()->and($festivity->right_image)->toBe($right);
    Storage::disk('public')->assertMissing($left);
    Storage::disk('public')->assertExists($right);

    $this->actingAs($admin)->delete(route('festivita.destroy_image', [$festivity, 'right']))->assertRedirect();

    expect(Festivity::count())->toBe(0);
    Storage::disk('public')->assertMissing($right);
});

test('l\'admin elimina l\'intera coppia', function () {
    $admin = User::factory()->create();
    $festivity = makeFestivity();

    $this->actingAs($admin)->delete(route('festivita.destroy', $festivity))->assertRedirect();

    expect(Festivity::count())->toBe(0);
    Storage::disk('public')->assertMissing([$festivity->left_image, $festivity->right_image]);
});

test('l\'admin carica una nuova festività con titolo, due immagini e una scadenza', function () {
    $admin = User::factory()->create();
    $expires = Carbon::now('Europe/Rome')->addWeek()->toDateString();

    $this->actingAs($admin)->put(route('festivita.save'), [
        'new' => [
            'title' => '  Pranzo di <b>Natale</b>  ',
            'left_image' => UploadedFile::fake()->image('sx.jpg', 800, 1200),
            'right_image' => UploadedFile::fake()->image('dx.png', 800, 1200),
            'expires_on' => $expires,
        ],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $festivity = Festivity::sole();
    expect($festivity->expires_on->toDateString())->toBe($expires)
        ->and($festivity->title)->toBe('Pranzo di Natale')
        ->and($festivity->left_image)->toEndWith('.webp');
    Storage::disk('public')->assertExists([$festivity->left_image, $festivity->right_image]);
});

test('per una nuova festività servono titolo, entrambe le immagini e una scadenza non passata', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->put(route('festivita.save'), [
        'new' => [
            'left_image' => UploadedFile::fake()->image('sx.jpg'),
            'expires_on' => Carbon::now('Europe/Rome')->subDay()->toDateString(),
        ],
    ])->assertSessionHasErrors([
        'new.title' => 'Inserisci il titolo della festività.',
        'new.right_image' => 'Carica l\'immagine di destra.',
        'new.expires_on' => 'La data di scadenza non può essere nel passato.',
    ]);

    expect(Festivity::count())->toBe(0);
});

test('con il blocco "nuova festività" vuoto il salvataggio non ne crea una', function () {
    $admin = User::factory()->create();
    $festivity = makeFestivity();

    $this->actingAs($admin)->put(route('festivita.save'), [
        'new' => ['title' => '', 'expires_on' => ''],
        'items' => [$festivity->id => ['title' => 'Nuovo titolo', 'expires_on' => '']],
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect(Festivity::count())->toBe(1)
        ->and($festivity->fresh()->title)->toBe('Nuovo titolo');
});

test('un solo salvataggio applica le modifiche a tutte le festività e aggiunge la nuova', function () {
    $admin = User::factory()->create();
    $first = makeFestivity();
    $second = makeFestivity(['expires_on' => Carbon::now('Europe/Rome')->addDays(5)->toDateString()]);
    $oldLeft = $first->left_image;
    $oldRight = $second->right_image;
    $expires = Carbon::now('Europe/Rome')->addDays(3)->toDateString();

    $this->actingAs($admin)->put(route('festivita.save'), [
        'items' => [
            $first->id => [
                'title' => 'Cenone di Capodanno',
                'left_image' => UploadedFile::fake()->image('nuova.jpg', 600, 900),
                'expires_on' => $expires,
            ],
            $second->id => [
                'title' => 'Pasqua',
                'right_image' => UploadedFile::fake()->image('pasqua.jpg', 600, 900),
                'expires_on' => '',
            ],
        ],
        'new' => [
            'title' => 'Ferragosto',
            'left_image' => UploadedFile::fake()->image('a.jpg'),
            'right_image' => UploadedFile::fake()->image('b.jpg'),
        ],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $first->refresh();
    $second->refresh();
    expect($first->title)->toBe('Cenone di Capodanno')
        ->and($first->left_image)->not->toBe($oldLeft)
        ->and($first->expires_on->toDateString())->toBe($expires)
        ->and($second->title)->toBe('Pasqua')
        ->and($second->right_image)->not->toBe($oldRight)
        ->and($second->expires_on)->toBeNull()
        ->and(Festivity::where('title', 'Ferragosto')->exists())->toBeTrue();
    Storage::disk('public')->assertMissing([$oldLeft, $oldRight]);
    Storage::disk('public')->assertExists([$first->left_image, $second->right_image]);
});

test('se un campo non è valido non viene salvato nulla', function () {
    $admin = User::factory()->create();
    $first = makeFestivity();
    $second = makeFestivity();
    $originalTitle = $first->title;

    $this->actingAs($admin)->put(route('festivita.save'), [
        'items' => [
            $first->id => ['title' => 'Titolo cambiato'],
            $second->id => ['title' => ''],
        ],
    ])->assertSessionHasErrors(["items.{$second->id}.title" => 'Inserisci il titolo della festività.']);

    expect($first->fresh()->title)->toBe($originalTitle);
});

test('una festività scaduta non ancora ripulita non blocca il salvataggio delle altre', function () {
    Cache::put('festivities_purge_lock', true, 3600);
    $admin = User::factory()->create();
    $past = Carbon::now('Europe/Rome')->subDays(2)->toDateString();
    $expired = makeFestivity(['expires_on' => $past]);
    $active = makeFestivity();

    $this->actingAs($admin)->put(route('festivita.save'), [
        'items' => [
            $expired->id => ['title' => $expired->title, 'expires_on' => $past],
            $active->id => ['title' => 'Aggiornata'],
        ],
    ])->assertSessionHasNoErrors();

    expect($active->fresh()->title)->toBe('Aggiornata');
});

test('nel pannello il titolo sta sopra le immagini e c\'è un solo pulsante di salvataggio', function () {
    $admin = User::factory()->create();
    $festivity = makeFestivity();
    $id = $festivity->id;

    $html = $this->actingAs($admin)->get(route('festivita.edit'))->assertOk()->getContent();

    expect(strpos($html, "items[{$id}][title]"))->toBeLessThan(strpos($html, "items[{$id}][left_image]"))
        ->and(substr_count($html, 'Salva tutte le modifiche'))->toBe(1)
        ->and(substr_count($html, 'form="festivita-admin-form"'))->toBe(1) // pulsante fisso "Salva tutto"
        ->and(substr_count($html, 'action="' . route('festivita.save') . '"'))->toBe(1);
});

test('i visitatori non possono gestire le festività', function () {
    $festivity = makeFestivity();

    $this->get(route('festivita.edit'))->assertRedirect(route('login'));
    $this->put(route('festivita.save'), ['items' => [$festivity->id => ['title' => 'x']]])
        ->assertRedirect(route('login'));
    $this->delete(route('festivita.destroy', $festivity))->assertRedirect(route('login'));
    $this->delete(route('festivita.destroy_image', [$festivity, 'left']))->assertRedirect(route('login'));

    expect(Festivity::count())->toBe(1)
        ->and($festivity->fresh()->title)->not->toBe('x');
});

// ── Migrazione non ancora eseguita (il deploy non esegue migrate) ──

test('senza la tabella delle festività il sito continua a funzionare', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:rollback', ['--path' => [
        'database/migrations/2026_11_30_140000_add_title_to_festivities_table.php',
        'database/migrations/2026_11_30_130000_create_festivities_table.php',
    ]]);
    expect(\Illuminate\Support\Facades\Schema::hasTable('festivities'))->toBeFalse();

    $this->get('/it')->assertOk()->assertDontSee('Scopri le festività');
    $this->get('/it/festivita')->assertRedirect(localized_route('home'));
    $this->get('/sitemap.xml')->assertOk()->assertDontSee('/it/festivita', false);

    $admin = User::factory()->create();
    $this->actingAs($admin)->get(route('festivita.edit'))
        ->assertOk()
        ->assertSee('migrazioni da eseguire');
});

test('con la tabella creata ma senza il campo titolo la funzione resta spenta', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:rollback', ['--path' => [
        'database/migrations/2026_11_30_140000_add_title_to_festivities_table.php',
    ]]);

    expect(Festivity::isReady())->toBeFalse();
    $this->get('/it')->assertOk()->assertDontSee('Scopri le festività');
});

// ── Pannello di gestione ─────────────────────────────

test('l\'admin vede nel pannello il form e tutte le festività, anche quelle scadute', function () {
    Cache::put('festivities_purge_lock', true, 3600); // nessuna pulizia automatica durante il test
    $admin = User::factory()->create();
    $active = makeFestivity(['title' => 'Natale']);
    $expired = makeFestivity([
        'title' => 'Ferragosto',
        'expires_on' => Carbon::now('Europe/Rome')->subDay()->toDateString(),
    ]);

    $this->actingAs($admin)->get(route('festivita.edit'))
        ->assertOk()
        ->assertSee('Gestione festività')
        ->assertSee('Nuova festività')
        ->assertSee('festivita-admin-form', false)
        ->assertSee($active->title)
        ->assertSee($expired->title)
        ->assertSee('Scaduta il');
});
