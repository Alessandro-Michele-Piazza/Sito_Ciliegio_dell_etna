<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use App\Services\PostGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PostController extends Controller
{
    public function __construct(private PostGallery $gallery)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tag = $request->query('tag');
        $search = $request->query('q');
        $year = $request->query('year');
        $query = Post::with('tags')->latest();

        if (!empty($tag)) {
            $query->whereHas('tags', function ($tagsQuery) use ($tag) {
                $tagsQuery->where('slug', $tag)->orWhere('name', $tag);
            });
        }

        if (!empty($search)) {
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('title', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        if (!empty($year)) {
            $query->whereYear('created_at', $year);
        }

        $posts = $query->paginate(6)->withQueryString();
        $tags = Tag::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('name')
            ->get();
        $years = Post::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('blog.index', compact('posts', 'tag', 'search', 'year', 'tags', 'years'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'tags' => 'nullable|string|max:255',
            ...$this->gallery->rules(),
        ], $this->gallery->messages());
        $galleryReady = PostGallery::isReady();
        if ($galleryReady) {
            $this->gallery->ensureWithinLimit($request);
        }

        $post = new Post();
        if ($galleryReady) {
            $post->user_id = $request->user()->id;
        }
        $cleanTitle = html_entity_decode($request->title);

        $post->title = $cleanTitle;
        $post->slug = $this->generateUniqueSlug($cleanTitle);
        $post->content = $request->content;

        if ($request->hasFile('image')) {
            $post->image = $this->storeWebp($request->file('image'));
        }

        $post->save();

        $this->syncTags($post, $request->input('tags'));
        if ($galleryReady) {
            $this->gallery->sync($post, $request);
        }

        $this->cleanOldPosts();

        return redirect(localized_route('blog.index'))->with('success', 'Post creato con successo!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $blog)
    { // Laravel usa l'ID automaticamente
        $this->loadRelations($blog);
        // Se non c'è un valore o il file non esiste in storage pubblico,
        // usiamo il placeholder presente in storage/app/public/media/placeholder.webp
        if (empty($blog->image) || !Storage::disk('public')->exists($blog->image)) {
            $blog->image = 'media/placeholder.webp';
        }

        return view('blog.show', ['post' => $blog]);
    }

    /**
     * Carica tag e galleria. Se le migrazioni della galleria non sono ancora
     * state eseguite, la galleria risulta semplicemente vuota.
     */
    private function loadRelations(Post $blog): void
    {
        $blog->load('tags');

        if (PostGallery::isReady()) {
            $blog->load('images');
        } else {
            $blog->setRelation('images', $blog->newCollection());
        }
    }

    private function cleanOldPosts()
    {
        $max = 100;
        $count = Post::count();
        if ($count > $max) {
            $toDelete = Post::orderBy('created_at', 'asc')->take($count - $max)->get();
            foreach ($toDelete as $old) {
                $old->delete(); // L'hook nel modello cancellerà anche l'immagine
            }
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $blog) // Cambiato $post in $blog per coerenza con la rotta
    {
        $this->loadRelations($blog);
        return view('blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $blog)
    {
        // Solo l'autore può modificare gli allegati della galleria.
        $editsGallery = PostGallery::isReady() && $this->gallery->hasInput($request);
        if ($editsGallery) {
            Gate::authorize('manageGallery', $blog);
        }

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'tags' => 'nullable|string|max:255',
            ...$this->gallery->rules(),
        ], $this->gallery->messages());
        if ($editsGallery) {
            $this->gallery->ensureWithinLimit($request, $blog);
        }

        $cleanTitle = html_entity_decode($request->title);

        $blog->title = $cleanTitle;
        $blog->slug = $this->generateUniqueSlug($cleanTitle, $blog->id);
        $blog->content = $request->content;

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $blog->image = $this->storeWebp($request->file('image'));
        }

        $blog->save();

        $this->syncTags($blog, $request->input('tags'));
        if ($editsGallery) {
            $this->gallery->sync($blog, $request);
        }

        return redirect(localized_route('blog.index'))->with('success', 'Post aggiornato con successo!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $blog)
    {
        // Se nel Modello Post hai messo l'hook 'deleting' (quello che ti ho dato prima),
        // l'immagine verrà cancellata automaticamente quando chiami delete().
        $blog->delete();

        return redirect(localized_route('blog.index'))->with('success', 'Post eliminato definitivamente.');
    }

    private function storeWebp($file): string
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getPathname());
        $image->scaleDown(1920, 1920);
        $encoded = $image->toWebp(80); // qualità 0-100

        $filename = $this->generateOriginalFilenamePath($file->getClientOriginalName());
        Storage::disk('public')->put($filename, $encoded);

        return $filename;
    }

    private function generateOriginalFilenamePath(string $originalName): string
    {
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $baseName = Str::of($baseName)
            ->ascii()
            ->replaceMatches('/[^A-Za-z0-9_-]+/', '_')
            ->trim('_-')
            ->lower()
            ->value();

        if ($baseName === '') {
            $baseName = 'blog-image';
        }

        $filename = 'blog_images/' . $baseName . '.webp';
        $suffix = 2;

        while (Storage::disk('public')->exists($filename)) {
            $filename = 'blog_images/' . $baseName . '-' . $suffix . '.webp';
            $suffix++;
        }

        return $filename;
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $suffix = 1;

        while (Post::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $suffix++;
            $slug = $baseSlug . '-' . $suffix;
        }

        return $slug;
    }

    private function syncTags(Post $post, ?string $rawTags): void
    {
        if ($rawTags === null) {
            $post->tags()->sync([]);
            Tag::pruneOrphans();
            return;
        }

        $names = collect(explode(',', $rawTags))
            ->map(fn($tag) => trim($tag))
            ->filter();

        $tagIds = $names->map(function ($name) {
            $slug = Str::slug($name);
            if ($slug === '') {
                return null;
            }

            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );

            return $tag->id;
        })->filter()->values();

        $post->tags()->sync($tagIds);
        Tag::pruneOrphans();
    }
}
