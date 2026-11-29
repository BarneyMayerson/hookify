<?php

declare(strict_types=1);

use App\Actions\PublishConfig;
use App\Models\Project;
use App\Support\ConfigCatalog;

describe('PublishConfig', function () {
    it('creates revision 1 on the first publish', function () {
        $project = Project::factory()->create();

        $config = (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');

        expect($config->revision)->toBe(1)
            ->and($config->revisions)->toHaveCount(1)
            ->and($config->revisions->first()->hash)->toBe(ConfigCatalog::hash('{"preset":"laravel"}'));
    });

    it('does not create a new revision for identical content', function () {
        $project = Project::factory()->create();

        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');
        $config = (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');

        expect($config->revision)->toBe(1)
            ->and($config->revisions()->count())->toBe(1);
    });

    it('keeps old revisions when the content changes', function () {
        $project = Project::factory()->create();

        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');
        $config = (new PublishConfig)($project, 'pint', '{"preset":"psr12"}');

        expect($config->revision)->toBe(2)
            ->and($config->revisions()->orderBy('revision')->pluck('content')->all())
            ->toBe(["{\"preset\":\"laravel\"}\n", "{\"preset\":\"psr12\"}\n"]);
    });

    it('treats CRLF and LF content as identical', function () {
        $project = Project::factory()->create();

        (new PublishConfig)($project, 'phpstan', "level: 8\r\npaths:\r\n  - app\r\n");
        $config = (new PublishConfig)($project, 'phpstan', "level: 8\npaths:\n  - app\n");

        expect($config->revision)->toBe(1);
    });

    it('stores LF line endings and exactly one trailing newline', function () {
        $project = Project::factory()->create();

        $config = (new PublishConfig)($project, 'phpstan', "level: 8\r\npaths:\r\n  - app\r\n\r\n\r\n");

        expect($config->current->content)->toBe("level: 8\npaths:\n  - app\n");
    });

    it('treats content differing only in trailing newlines as identical', function () {
        $project = Project::factory()->create();

        (new PublishConfig)($project, 'phpstan', 'level: 8');
        $config = (new PublishConfig)($project, 'phpstan', "level: 8\n\n");

        expect($config->revision)->toBe(1);
    });

    it('keeps configs of different tools independent', function () {
        $project = Project::factory()->create();

        (new PublishConfig)($project, 'pint', '{"preset":"laravel"}');
        $phpstan = (new PublishConfig)($project, 'phpstan', 'level: 8');

        expect($phpstan->revision)->toBe(1)
            ->and($project->configs()->count())->toBe(2);
    });

    it('rejects an unknown tool', function (): void {
        $project = Project::factory()->create();

        expect(fn () => (new PublishConfig)($project, 'bashrc', 'x'))
            ->toThrow(InvalidArgumentException::class);
    });

    it('rejects invalid JSON for JSON tools', function (): void {
        $project = Project::factory()->create();

        expect(fn () => (new PublishConfig)($project, 'pint', '{not json'))
            ->toThrow(InvalidArgumentException::class);
    });

    it('rejects empty and oversized content', function (): void {
        $project = Project::factory()->create();

        expect(fn () => (new PublishConfig)($project, 'phpstan', "  \n"))
            ->toThrow(InvalidArgumentException::class)
            ->and(fn () => (new PublishConfig)($project, 'phpstan', str_repeat('a', ConfigCatalog::MAX_BYTES + 1)))
            ->toThrow(InvalidArgumentException::class);
    });
});
