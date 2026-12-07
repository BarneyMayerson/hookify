<?php

declare(strict_types=1);

use App\Actions\PublishConfig;
use App\Models\Project;
use App\Models\User;
use App\Support\ConfigCatalog;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('Project config controller', function () {
    it('redirects guests away from the page', function () {
        [$project] = Project::createWithToken(User::factory()->create(), 'Acme');

        get(route('projects.configs.index', $project))->assertRedirectToRoute('login');
    });

    it('lists every catalog tool with its names and current content', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');
        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');

        actingAs($user)
            ->get(route('projects.configs.index', $project))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Configs')
                ->where('project.name', 'Acme')
                ->where('maxBytes', ConfigCatalog::MAX_BYTES)
                ->has('configs', count(ConfigCatalog::all()))
                ->where('configs.0.tool', 'pint')
                ->where('configs.0.path', 'pint.json')
                ->where('configs.0.paths', ['pint.json'])
                ->where('configs.0.revision', 1)
                ->where('configs.0.content', "{\"preset\":\"laravel\"}\n")
                ->where('configs.1.tool', 'phpstan')
                ->where('configs.1.path', 'phpstan.neon')
                ->where('configs.1.paths', ['phpstan.neon', 'phpstan.neon.dist', 'phpstan.dist.neon'])
                ->where('configs.1.revision', null)
                ->where('configs.1.content', ''));
    });

    it('shows the chosen file name', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');
        (new PublishConfig)($project, 'phpstan', 'level: 8', 'phpstan.neon.dist');

        actingAs($user)
            ->get(route('projects.configs.index', $project))
            ->assertInertia(fn (Assert $page) => $page->where('configs.1.path', 'phpstan.neon.dist'));
    });

    it('publishes a config and redirects back', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');

        actingAs($user)
            ->from(route('projects.configs.index', $project))
            ->put(route('projects.configs.update', [$project, 'pint']), ['content' => '{"preset":"psr12"}'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.configs.index', $project));

        $config = $project->configs()->where('tool', 'pint')->firstOrFail();

        expect($config->revision)->toBe(1)
            ->and($config->path)->toBe('pint.json')
            ->and($config->current->content)->toBe("{\"preset\":\"psr12\"}\n");
    });

    it('publishes under a chosen file name', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');

        actingAs($user)
            ->put(route('projects.configs.update', [$project, 'phpstan']), [
                'content' => 'level: 8',
                'path' => 'phpstan.dist.neon',
            ])
            ->assertSessionHasNoErrors();

        expect($project->configs()->where('tool', 'phpstan')->firstOrFail()->path)->toBe('phpstan.dist.neon');
    });

    it('rejects a file name that does not belong to the tool', function (string $path) {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');

        actingAs($user)
            ->put(route('projects.configs.update', [$project, 'phpstan']), ['content' => 'level: 8', 'path' => $path])
            ->assertSessionHasErrors('path')
            ->assertSessionDoesntHaveErrors('content');

        expect($project->configs()->count())->toBe(0);
    })->with(['pint.json', 'phpstan.php', '../phpstan.neon']);

    it('validates the content against the stored file name when none is sent', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');
        (new PublishConfig)($project, 'prettier', 'semi: false', '.prettierrc');

        // `.prettierrc` is not strict JSON, so YAML must be accepted without repeating the name.
        actingAs($user)
            ->put(route('projects.configs.update', [$project, 'prettier']), ['content' => 'semi: true'])
            ->assertSessionHasNoErrors();

        expect($project->configs()->where('tool', 'prettier')->firstOrFail()->revision)->toBe(2);
    });

    it('does not create a revision when nothing changed', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');
        (new PublishConfig)($project, 'pint', '{"preset":"psr12"}');

        actingAs($user)
            ->put(route('projects.configs.update', [$project, 'pint']), ['content' => '{"preset":"psr12"}']);

        expect($project->configs()->where('tool', 'pint')->firstOrFail()->revision)->toBe(1);
    });

    it('validates the content', function (string $tool, string $content) {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');

        actingAs($user)
            ->put(route('projects.configs.update', [$project, $tool]), ['content' => $content])
            ->assertSessionHasErrors('content');

        expect($project->configs()->count())->toBe(0);
    })->with([
        'invalid JSON for a JSON tool' => ['pint', '{not json'],
        'empty content' => ['phpstan', ''],
        'whitespace only' => ['phpstan', "  \n"],
        'too large' => ['phpstan', fn () => str_repeat('a', ConfigCatalog::MAX_BYTES + 1)],
    ]);

    it('returns 404 for a tool outside the catalog', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');

        actingAs($user)
            ->put("/projects/{$project->id}/configs/eslint", ['content' => 'x'])
            ->assertNotFound();
    });

    it('removes a published config', function () {
        $user = User::factory()->create();
        [$project] = Project::createWithToken($user, 'Acme');
        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');
        (new PublishConfig)($project, 'phpstan', 'level: 8');

        actingAs($user)
            ->delete(route('projects.configs.destroy', [$project, 'pint']))
            ->assertRedirect();

        expect($project->configs()->pluck('tool')->all())->toBe(['phpstan']);
    });

    it('forbids other users from every action', function () {
        [$project] = Project::createWithToken(User::factory()->create(), 'Acme');
        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');
        $stranger = User::factory()->create();

        actingAs($stranger)->get(route('projects.configs.index', $project))->assertForbidden();
        actingAs($stranger)
            ->put(route('projects.configs.update', [$project, 'pint']), ['content' => '{}'])
            ->assertForbidden();
        actingAs($stranger)->delete(route('projects.configs.destroy', [$project, 'pint']))->assertForbidden();

        expect($project->configs()->where('tool', 'pint')->firstOrFail()->revision)->toBe(1);
    });
});
