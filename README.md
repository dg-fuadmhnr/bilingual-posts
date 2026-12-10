# Bilingual Posts (`dg-fuadmhnr/bilingual-posts`)

Multilingual (**ID / EN**) Posts module for **Filament 4 / 5** with parent-child translations, language-matched category selection, SEO meta tags, and **Filament Shield** RBAC compatibility.

---

## Requirements

- PHP **8.2+**
- Laravel **11.x / 12.x / 13.x**
- Filament **4.x / 5.x**

---

## Installation

### 1. Require the package

```bash
composer require dg-fuadmhnr/bilingual-posts
```

*(This automatically installs `dg-fuadmhnr/bilingual-core` and `dg-fuadmhnr/bilingual-categories`.)*

### 2. Publish and run migrations

```bash
php artisan vendor:publish --tag="bilingual-categories-migrations"
php artisan vendor:publish --tag="bilingual-posts-migrations"
php artisan migrate
```

### 3. Register the Filament Plugins

Register **both** `CategoriesPlugin` and `PostsPlugin` in your `PanelProvider` (e.g. `app/Providers/Filament/AdminPanelProvider.php`):

```php
use DgFuadmhnr\BilingualCategories\CategoriesPlugin;
use DgFuadmhnr\BilingualPosts\PostsPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            CategoriesPlugin::make(),
            PostsPlugin::make(),
        ]);
}
```

### 4. Generate RBAC Permissions (Filament Shield)

If your project uses `bezhansalleh/filament-shield`, run:

```bash
php artisan shield:generate --all
```

---

## Customization

### Fluent Plugin Options

```php
use Illuminate\Database\Eloquent\Builder;

PostsPlugin::make()
    ->navigationGroup('Content')
    ->navigationSort(3)
    ->navigationIcon('heroicon-o-rectangle-stack')
    // Optional: filter out specific posts from the admin table
    ->modifyQueryUsing(fn (Builder $query) => $query->whereDoesntHave(
        'categories',
        fn (Builder $q) => $q->where('slug', 'events')
    ))
    // Optional: enable the "Preview" header button in EditPost
    ->previewUrlUsing(fn ($record) => route('posts.preview', $record->slug));
```

### Publish Config & Translations (Optional)

```bash
php artisan vendor:publish --tag="bilingual-posts-config"
php artisan vendor:publish --tag="bilingual-posts-translations"
```

In `config/bilingual-posts.php`, you can customize:
- `media_disk` (default `'public'`) & `media_directory` (default `'posts'`)
- `url_prefix` (default `'blog'`)
- `preview_routes` (`default` and `secondary` Laravel route names for signed draft previews)

---

## Usage in Application Code

```php
use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use DgFuadmhnr\BilingualPosts\Models\Post;

// Fetch published Indonesian posts with their categories
$posts = Post::query()
    ->with('categories')
    ->where('language', 'id')
    ->whereNull('parent_id')
    ->where('status', PostStatus::Published)
    ->latest('published_at')
    ->paginate(12);

// Get translation & generated URL
$post = Post::where('slug', 'judul-artikel')->where('language', 'id')->first();
$englishPost = $post?->translation('en');
$url = $post?->getUrl();
```

---

## License

MIT
