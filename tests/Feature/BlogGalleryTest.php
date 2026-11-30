<?php

use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->withoutVite();
});

function makePost(?User $author = null, array $attributes = []): Post
{
    $post = new Post(array_merge([
        'title' => 'Raccolta delle ciliegie',
        'slug' => 'raccolta-delle-ciliegie',
        'content' => '<p>Contenuto di prova</p>',
    ], $attributes));
    $post->user_id = $author?->id;
    $post->save();

    return $post;
}

function addImage(Post $post, int $position, ?string $caption = null): PostImage
{
    $path = "blog_gallery/{$post->id}/img{$position}.webp";
    $thumb = "blog_gallery/{$post->id}/thumbs/img{$position}.webp";
    Storage::disk('public')->put($path, 'full');
    Storage::disk('public')->put($thumb, 'thumb');

    return $post->images()->create([
        'path' => $path,
        'thumb_path' => $thumb,
        'caption' => $caption,
        'position' => $position,
    ]);
}

function postPayload(array $extra = []): array
{
    return array_merge([
        'title' => 'Raccolta delle ciliegie',
        'content' => '<p>Contenuto di prova</p>',
    ], $extra);
}

// ── Upload ──────────────────────────────────────────

test('l\'autore crea un articolo con più immagini, didascalie e ordine', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('blog.store'), postPayload([
        'gallery' => [
            UploadedFile::fake()->image('prima.jpg', 1200, 800),
            UploadedFile::fake()->image('seconda.png', 800, 600),
            UploadedFile::fake()->image('terza.gif', 300, 300),
        ],
        'gallery_captions' => [0 => 'Prima', 1 => '', 2 => 'Terza'],
        'gallery_order' => 'n2,n0,n1',
    ]))->assertRedirect()->assertSessionHasNoErrors();

    $post = Post::firstOrFail();
    expect($post->user_id)->toBe($user->id);

    $images = $post->images;
    expect($images)->toHaveCount(3)
        ->and($images->pluck('caption')->all())->toBe(['Terza', 'Prima', null])
        ->and($images->pluck('position')->all())->toBe([0, 1, 2]);

    // Immagine grande in WebP (GIF conservata originale) + miniatura WebP
    expect($images[0]->path)->toEndWith('.gif')
        ->and($images[1]->path)->toEndWith('.webp');

    foreach ($images as $image) {
        Storage::disk('public')->assertExists([$image->path, $image->thumb_path]);
        expect($image->thumb_path)->toStartWith("blog_gallery/{$post->id}/thumbs/");
    }

    // La miniatura viene ritagliata alle dimensioni configurate
    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($images[1]->thumb_path));
    expect([$width, $height])->toBe([config('blog.gallery.thumb_width'), config('blog.gallery.thumb_height')]);
});

test('l\'autore aggiorna la galleria: rimuove, modifica didascalie, aggiunge e riordina', function () {
    $user = User::factory()->create();
    $post = makePost($user);
    $a = addImage($post, 0, 'A');
    $b = addImage($post, 1, 'B');
    $c = addImage($post, 2, 'C');

    $this->actingAs($user)->put(route('blog.update', $post->slug), postPayload([
        'gallery_remove' => [$b->id],
        'gallery_existing' => [
            $a->id => ['caption' => 'A modificata'],
            $c->id => ['caption' => ''],
        ],
        'gallery' => [UploadedFile::fake()->image('nuova.jpg')],
        'gallery_captions' => [0 => 'Nuova'],
        'gallery_order' => "e{$c->id},n0,e{$a->id}",
    ]))->assertRedirect()->assertSessionHasNoErrors();

    $images = $post->fresh()->images;
    expect($images->pluck('caption')->all())->toBe([null, 'Nuova', 'A modificata'])
        ->and($images->pluck('position')->all())->toBe([0, 1, 2]);

    expect(PostImage::find($b->id))->toBeNull();
    Storage::disk('public')->assertMissing([$b->path, $b->thumb_path]);
});

// ── Permessi ────────────────────────────────────────

test('un utente che non è l\'autore non può modificare la galleria', function () {
    $author = User::factory()->create();
    $other = User::factory()->create();
    $post = makePost($author);
    $image = addImage($post, 0);

    $this->actingAs($other)->put(route('blog.update', $post->slug), postPayload([
        'gallery' => [UploadedFile::fake()->image('intrusa.jpg')],
    ]))->assertForbidden();

    $this->actingAs($other)->put(route('blog.update', $post->slug), postPayload([
        'gallery_remove' => [$image->id],
    ]))->assertForbidden();

    expect($post->images()->count())->toBe(1);
    Storage::disk('public')->assertExists($image->path);
});

test('un utente che non è l\'autore può ancora modificare il testo senza toccare la galleria', function () {
    $post = makePost(User::factory()->create());
    addImage($post, 0);

    $this->actingAs(User::factory()->create())
        ->put(route('blog.update', $post->slug), postPayload(['title' => 'Titolo nuovo']))
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($post->fresh()->title)->toBe('Titolo nuovo')
        ->and($post->images()->count())->toBe(1);
});

test('i post senza autore (creati prima della galleria) sono gestibili da ogni utente autenticato', function () {
    $post = makePost(null);

    $this->actingAs(User::factory()->create())->put(route('blog.update', $post->slug), postPayload([
        'gallery' => [UploadedFile::fake()->image('foto.jpg')],
    ]))->assertRedirect()->assertSessionHasNoErrors();

    expect($post->images()->count())->toBe(1);
});

test('un ospite non può caricare immagini', function () {
    $post = makePost(User::factory()->create());

    $this->put(route('blog.update', $post->slug), postPayload([
        'gallery' => [UploadedFile::fake()->image('foto.jpg')],
    ]))->assertRedirect(route('login'));

    expect(PostImage::count())->toBe(0);
});

test('la pagina di modifica mostra la gestione galleria solo all\'autore', function () {
    $author = User::factory()->create();
    $post = makePost($author);

    $this->actingAs($author)->get(route('blog.edit', $post->slug))
        ->assertOk()
        ->assertSee('data-gallery-manager', false);

    $this->actingAs(User::factory()->create())->get(route('blog.edit', $post->slug))
        ->assertOk()
        ->assertDontSee('data-gallery-manager', false)
        ->assertSee('Solo l\'autore dell\'articolo', false);
});

// ── Validazione ─────────────────────────────────────

test('la galleria accetta solo immagini nei formati ammessi', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('blog.store'), postPayload([
        'gallery' => [UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf')],
    ]))->assertSessionHasErrors('gallery.0');

    $this->actingAs($user)->post(route('blog.store'), postPayload([
        'gallery' => [UploadedFile::fake()->create('vettoriale.svg', 10, 'image/svg+xml')],
    ]))->assertSessionHasErrors('gallery.0');

    expect(Post::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

test('la dimensione massima dei file è configurabile', function () {
    config(['blog.gallery.max_file_size_kb' => 100]);

    $this->actingAs(User::factory()->create())->post(route('blog.store'), postPayload([
        'gallery' => [UploadedFile::fake()->image('grande.jpg')->size(150)],
    ]))->assertSessionHasErrors('gallery.0');

    expect(Post::count())->toBe(0);
});

test('il numero massimo di immagini è configurabile e conta anche quelle già presenti', function () {
    config(['blog.gallery.max_images' => 2]);
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('blog.store'), postPayload([
        'gallery' => [
            UploadedFile::fake()->image('1.jpg'),
            UploadedFile::fake()->image('2.jpg'),
            UploadedFile::fake()->image('3.jpg'),
        ],
    ]))->assertSessionHasErrors('gallery');
    expect(Post::count())->toBe(0);

    $post = makePost($user);
    $existing = addImage($post, 0);
    addImage($post, 1);

    $this->actingAs($user)->put(route('blog.update', $post->slug), postPayload([
        'gallery' => [UploadedFile::fake()->image('3.jpg')],
    ]))->assertSessionHasErrors('gallery');
    expect($post->images()->count())->toBe(2);

    // Rimuovendone una, c'è di nuovo posto
    $this->actingAs($user)->put(route('blog.update', $post->slug), postPayload([
        'gallery_remove' => [$existing->id],
        'gallery' => [UploadedFile::fake()->image('3.jpg')],
    ]))->assertSessionHasNoErrors();
    expect($post->images()->count())->toBe(2);
});

// ── Pulizia storage ─────────────────────────────────

test('eliminando un articolo vengono rimossi anche i file della galleria', function () {
    $user = User::factory()->create();
    $post = makePost($user);
    $images = collect([addImage($post, 0), addImage($post, 1)]);

    $this->actingAs($user)->delete(route('blog.destroy', $post->slug))->assertRedirect();

    expect(PostImage::count())->toBe(0);
    foreach ($images as $image) {
        Storage::disk('public')->assertMissing([$image->path, $image->thumb_path]);
    }
    Storage::disk('public')->assertMissing("blog_gallery/{$post->id}");
});

// ── Rendering ───────────────────────────────────────

test('la pagina dell\'articolo mostra la galleria con miniature, alt text e lightbox', function () {
    $post = makePost(User::factory()->create());
    $first = addImage($post, 1, 'Il ciliegio in fiore');
    $second = addImage($post, 0);

    $response = $this->get(route('localized.it.blog.show', ['blog' => $post->slug]))->assertOk();

    $response->assertSee('data-blog-gallery', false)
        ->assertSee('<dialog class="blog-lightbox"', false)
        ->assertSee('loading="lazy"', false)
        ->assertSee(route('uploads.serve', $first->thumb_path), false)
        ->assertSee(route('uploads.serve', $first->path), false)
        ->assertSee('alt="Il ciliegio in fiore"', false)
        ->assertSee('alt="Raccolta delle ciliegie – immagine 1"', false)
        // Ordine: position 0 prima di position 1
        ->assertSeeInOrder([route('uploads.serve', $second->thumb_path), route('uploads.serve', $first->thumb_path)], false)
        // Galleria tra titolo e contenuto
        ->assertSeeInOrder(['blog-show__title', 'data-blog-gallery', 'Contenuto di prova'], false);
});

test('la galleria non compare se l\'articolo non ha immagini', function () {
    $post = makePost(User::factory()->create());

    $this->get(route('localized.it.blog.show', ['blog' => $post->slug]))
        ->assertOk()
        ->assertDontSee('data-blog-gallery', false)
        ->assertDontSee('blog-lightbox', false);
});

// ── Migrazioni non ancora eseguite (es. subito dopo il deploy) ──

test('senza le migrazioni della galleria il blog continua a funzionare', function () {
    $user = User::factory()->create();
    $post = makePost(null);

    // Riporta il database allo stato precedente alla galleria
    // (solo le due migrazioni della galleria, indipendentemente da quelle aggiunte dopo)
    Artisan::call('migrate:rollback', ['--path' => [
        'database/migrations/2026_11_30_100100_create_post_images_table.php',
        'database/migrations/2026_11_30_100000_add_user_id_to_posts_table.php',
    ]]);
    expect(Schema::hasTable('post_images'))->toBeFalse()
        ->and(Schema::hasColumn('posts', 'user_id'))->toBeFalse();

    $this->get(route('localized.it.blog.show', ['blog' => $post->slug]))
        ->assertOk()
        ->assertDontSee('data-blog-gallery', false);

    $this->actingAs($user)->get(route('blog.create'))
        ->assertOk()
        ->assertSee('La galleria sarà disponibile', false);

    $this->actingAs($user)->get(route('blog.edit', $post->slug))->assertOk();

    $this->actingAs($user)->post(route('blog.store'), postPayload(['title' => 'Nuovo articolo']))
        ->assertRedirect()->assertSessionHasNoErrors();

    $this->actingAs($user)->put(route('blog.update', $post->slug), postPayload(['title' => 'Titolo cambiato']))
        ->assertRedirect()->assertSessionHasNoErrors();

    $this->actingAs($user)->delete(route('blog.destroy', 'titolo-cambiato'))->assertRedirect();

    expect(Post::pluck('title')->all())->toBe(['Nuovo articolo']);

    // Ripristina lo schema per i test successivi
    Artisan::call('migrate');
    expect(Schema::hasTable('post_images'))->toBeTrue();
});
