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
        ->assertSee('Gestione festività')
        ->assertSee('Nuova festività');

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
        ->assertDontSee('Gestione festività');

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

test('l\'admin carica una nuova festività con due immagini e una scadenza', function () {
    $admin = User::factory()->create();
    $expires = Carbon::now('Europe/Rome')->addWeek()->toDateString();

    $this->actingAs($admin)->post(route('festivita.store'), [
        'title' => '  Pranzo di <b>Natale</b>  ',
        'left_image' => UploadedFile::fake()->image('sx.jpg', 800, 1200),
        'right_image' => UploadedFile::fake()->image('dx.png', 800, 1200),
        'expires_on' => $expires,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $festivity = Festivity::sole();
    expect($festivity->expires_on->toDateString())->toBe($expires)
        ->and($festivity->title)->toBe('Pranzo di Natale')
        ->and($festivity->left_image)->toEndWith('.webp');
    Storage::disk('public')->assertExists([$festivity->left_image, $festivity->right_image]);
});

test('per una nuova festività servono titolo, entrambe le immagini e una scadenza non passata', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('festivita.store'), [
        'left_image' => UploadedFile::fake()->image('sx.jpg'),
        'expires_on' => Carbon::now('Europe/Rome')->subDay()->toDateString(),
    ])->assertSessionHasErrorsIn('festivityCreate', ['title', 'right_image', 'expires_on']);

    expect(Festivity::count())->toBe(0);
});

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

test('l\'admin sostituisce un\'immagine e cambia titolo e scadenza', function () {
    $admin = User::factory()->create();
    $festivity = makeFestivity();
    $oldLeft = $festivity->left_image;
    $expires = Carbon::now('Europe/Rome')->addDays(3)->toDateString();

    $this->actingAs($admin)->put(route('festivita.update', $festivity), [
        'title' => 'Cenone di Capodanno',
        'left_image' => UploadedFile::fake()->image('nuova.jpg', 600, 900),
        'expires_on' => $expires,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $festivity->refresh();
    expect($festivity->left_image)->not->toBe($oldLeft)
        ->and($festivity->title)->toBe('Cenone di Capodanno')
        ->and($festivity->expires_on->toDateString())->toBe($expires);
    Storage::disk('public')->assertMissing($oldLeft);
    Storage::disk('public')->assertExists([$festivity->left_image, $festivity->right_image]);
});

test('i visitatori non possono gestire le festività', function () {
    $festivity = makeFestivity();

    $this->post(route('festivita.store'))->assertRedirect(route('login'));
    $this->delete(route('festivita.destroy', $festivity))->assertRedirect(route('login'));
    $this->delete(route('festivita.destroy_image', [$festivity, 'left']))->assertRedirect(route('login'));
    $this->put(route('festivita.update', $festivity))->assertRedirect(route('login'));

    expect(Festivity::count())->toBe(1);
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
    $this->actingAs($admin)->get('/it/festivita')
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