<?php

use App\Filament\Pages\GitHubDashboard;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Services\Articles\Translation\TranslationPrompt;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

uses(RefreshDatabase::class);

it('redirects the welcome page to the admin panel', function () {
    $this->get('/')->assertRedirect('/admin');
});

it('adds security headers to responses', function () {
    $this->get('/api/health')
        ->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Content-Security-Policy');
});

it('does not default cors to a wildcard origin', function () {
    expect(config('cors.allowed_origins'))->not->toContain('*')
        ->and(config('cors.allowed_origins'))->not->toBeEmpty();
});

it('allows the production front origins on the public api', function (string $origin) {
    config([
        'cors.allowed_origins' => [
            'https://renaudfradin.vercel.app',
            'https://renaudfradinphoto.vercel.app',
        ],
    ]);

    $this->withHeaders(['Origin' => $origin])
        ->getJson('/api/health')
        ->assertOk()
        ->assertHeader('Access-Control-Allow-Origin', $origin);
})->with([
    'https://renaudfradin.vercel.app',
    'https://renaudfradinphoto.vercel.app',
]);

it('rejects an unknown browser origin on the public api', function () {
    config([
        'cors.allowed_origins' => [
            'https://renaudfradin.vercel.app',
            'https://renaudfradinphoto.vercel.app',
        ],
    ]);

    $this->withHeaders(['Origin' => 'https://evil.example'])
        ->getJson('/api/health')
        ->assertOk()
        ->assertHeaderMissing('Access-Control-Allow-Origin');
});

it('lists production and local origins in the object storage cors file', function () {
    $cors = json_decode((string) file_get_contents(base_path('cors.json')), true);

    expect($cors['CORSRules'][0]['AllowedOrigins'])
        ->toContain('https://renaudfradin.vercel.app')
        ->toContain('https://renaudfradinphoto.vercel.app')
        ->toContain('http://localhost:3000')
        ->not->toContain('*')
        ->not->toContain('https://renaudfradin.vercel.app/')
        ->and($cors['CORSRules'][0]['AllowedMethods'])->toBe(['GET', 'HEAD']);
});

it('allows a verified user with a role to access the panel', function () {
    $user = User::factory()->admin()->create();

    expect($user->canAccessPanel(Filament::getPanel('admin')))->toBeTrue();
});

it('denies panel access when the email is not verified', function () {
    $user = User::factory()->admin()->unverified()->create();

    expect($user->canAccessPanel(Filament::getPanel('admin')))->toBeFalse();
});

it('denies panel access when an allow-list is configured and the email is absent', function () {
    config(['app.panel_allowed_emails' => ['allowed@example.com']]);

    $user = User::factory()->admin()->create(['email' => 'other@example.com']);

    expect($user->canAccessPanel(Filament::getPanel('admin')))->toBeFalse();
});

it('restricts the github dashboard to admins', function () {
    $admin = User::factory()->admin()->create();
    $demo = User::factory()->demo()->create();

    $this->actingAs($admin);
    expect(GitHubDashboard::canAccess())->toBeTrue();

    $this->actingAs($demo);
    expect(GitHubDashboard::canAccess())->toBeFalse();
});

it('enforces password defaults with a minimum length', function () {
    $rule = Password::defaults();

    expect($rule)->toBeInstanceOf(Password::class);

    $validator = validator(
        ['password' => 'short'],
        ['password' => ['required', Password::defaults()]],
    );

    expect($validator->fails())->toBeTrue();

    $ok = validator(
        ['password' => 'LongEnough12'],
        ['password' => ['required', Password::defaults()]],
    );

    expect($ok->fails())->toBeFalse();
});

it('rate limits completed article reads more strictly', function () {
    config(['rate_limiting.article_read.limit' => 2]);
    RateLimiter::clear('article-read');

    $article = Article::factory()->create([
        'active' => true,
        'slug' => 'limited-read',
    ]);

    $this->postJson('/api/article/limited-read/read')->assertNoContent();
    $this->postJson('/api/article/limited-read/read')->assertNoContent();
    $this->postJson('/api/article/limited-read/read')->assertStatus(429);
});

it('does not expose the active flag on public article and category payloads', function () {
    $category = Category::factory()->create(['active' => true, 'slug' => 'public-category']);
    Article::factory()->create([
        'active' => true,
        'slug' => 'public-article',
        'category_id' => $category->id,
    ]);

    $this->getJson('/api/articles')
        ->assertOk()
        ->assertJsonMissingPath('data.0.active');

    $this->getJson('/api/category/public-category')
        ->assertOk()
        ->assertJsonMissingPath('data.active');
});

it('wraps translation payloads in delimiters and rejects oversized articles', function () {
    $prompt = TranslationPrompt::text([
        'title' => 'Titre',
        'content' => [],
    ]);

    expect($prompt)->toContain(TranslationPrompt::START_DELIMITER)
        ->and($prompt)->toContain(TranslationPrompt::END_DELIMITER)
        ->and($prompt)->toContain('Titre');

    expect(fn () => TranslationPrompt::text([
        'title' => str_repeat('a', TranslationPrompt::MAX_ARTICLE_JSON_BYTES),
        'content' => [],
    ]))->toThrow(RuntimeException::class);
});

it('seeds default users only in local and testing', function () {
    $this->artisan('db:seed', ['--class' => DatabaseSeeder::class])
        ->assertSuccessful();

    expect(User::query()->where('email', 'test@gmail.com')->exists())->toBeTrue();
});
