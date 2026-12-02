<?php

declare(strict_types=1);

use App\Actions\PublishConfig;
use App\Models\Project;
use App\Models\User;
use App\Support\ConfigCatalog;

use function Pest\Laravel\getJson;

/**
 * @return array<string, string>
 */
function cliAuthHeaders(string $projectToken): array
{
    return ['Authorization' => 'Bearer '.$projectToken];
}

describe('GET /api/v1/configs', function (): void {
    it('returns current content, hash and earlier revision hashes', function (): void {
        [$project, $token] = Project::createWithToken(User::factory()->create(), 'Acme');

        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');
        (new PublishConfig)($project, 'pint', '{"preset":"psr12"}');

        getJson('/api/v1/configs', cliAuthHeaders($token))
            ->assertOk()
            ->assertJsonPath('configs.0.tool', 'pint')
            ->assertJsonPath('configs.0.path', 'pint.json')
            ->assertJsonPath('configs.0.revision', 2)
            ->assertJsonPath('configs.0.hash', ConfigCatalog::hash('{"preset":"psr12"}'))
            ->assertJsonPath('configs.0.known_hashes', [ConfigCatalog::hash('{"preset":"laravel"}')])
            // Stored content is normalized: LF endings and one trailing newline.
            ->assertJsonPath('configs.0.content', ConfigCatalog::normalize('{"preset":"psr12"}'));
    });

    it('returns configs in catalog order', function (): void {
        [$project, $token] = Project::createWithToken(User::factory()->create(), 'Acme');

        (new PublishConfig)($project, 'gitleaks', 'title = "x"');
        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');

        getJson('/api/v1/configs', cliAuthHeaders($token))
            ->assertOk()
            ->assertJsonPath('configs.0.tool', 'pint')
            ->assertJsonPath('configs.1.tool', 'gitleaks');
    });

    it('returns the chosen file name', function (): void {
        [$project, $token] = Project::createWithToken(User::factory()->create(), 'Acme');

        (new PublishConfig)($project, 'phpstan', 'level: 8', 'phpstan.neon.dist');

        getJson('/api/v1/configs', cliAuthHeaders($token))
            ->assertOk()
            ->assertJsonPath('configs.0.tool', 'phpstan')
            ->assertJsonPath('configs.0.path', 'phpstan.neon.dist');
    });

    it('falls back to the default name when the stored one left the catalog', function (): void {
        [$project, $token] = Project::createWithToken(User::factory()->create(), 'Acme');

        (new PublishConfig)($project, 'phpstan', 'level: 8');
        $project->configs()->where('tool', 'phpstan')->update(['path' => 'removed.neon']);

        getJson('/api/v1/configs', cliAuthHeaders($token))
            ->assertOk()
            ->assertJsonPath('configs.0.path', 'phpstan.neon');
    });

    it('does not leak configs of other projects', function (): void {
        [, $token] = Project::createWithToken(User::factory()->create(), 'Acme');

        (new PublishConfig)(Project::factory()->create(), 'pint', '{"preset":"laravel"}');

        getJson('/api/v1/configs', cliAuthHeaders($token))
            ->assertOk()
            ->assertJsonCount(0, 'configs');
    });
});
