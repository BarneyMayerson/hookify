<?php

declare(strict_types=1);

use App\Support\ConfigCatalog;

describe('ConfigCatalog', function () {
    it('pins the table that hookify-cli carries a copy of', function () {
        // Change this together with ALLOWED_PATHS in hookify-cli (src/configs-plan.js).
        expect(array_map(fn (array $tool): array => array_keys($tool['paths']), ConfigCatalog::all()))->toBe([
            'pint' => ['pint.json'],
            'phpstan' => ['phpstan.neon', 'phpstan.neon.dist', 'phpstan.dist.neon'],
            'oxlint' => ['.oxlintrc.json', '.oxlintrc.jsonc'],
            'gitleaks' => ['.gitleaks.toml'],
            'prettier' => [
                '.prettierrc.json',
                '.prettierrc',
                '.prettierrc.yaml',
                '.prettierrc.yml',
                '.prettierrc.json5',
                '.prettierrc.toml',
            ],
            'commitlint' => ['.commitlintrc.json', '.commitlintrc', '.commitlintrc.yaml', '.commitlintrc.yml'],
        ]);
    });

    it('never lists a config that is executed as code', function () {
        foreach (ConfigCatalog::all() as $meta) {
            foreach (array_keys($meta['paths']) as $path) {
                expect($path)->not->toMatch('/\.(c|m)?[jt]s$|\.php$/');
            }
        }
    });

    it('lists only plain file names for the repository root', function () {
        foreach (ConfigCatalog::all() as $meta) {
            foreach (array_keys($meta['paths']) as $path) {
                expect($path)->toMatch('/^[A-Za-z0-9._-]+$/')->not->toContain('..');
            }
        }
    });

    it('uses the first path of a tool as its default', function () {
        expect(ConfigCatalog::defaultPath('phpstan'))->toBe('phpstan.neon')
            ->and(ConfigCatalog::defaultPath('prettier'))->toBe('.prettierrc.json');
    });

    it('knows which names belong to which tool', function () {
        expect(ConfigCatalog::hasPath('phpstan', 'phpstan.neon.dist'))->toBeTrue()
            ->and(ConfigCatalog::hasPath('phpstan', 'pint.json'))->toBeFalse()
            ->and(ConfigCatalog::hasPath('unknown', 'pint.json'))->toBeFalse();
    });

    it('rejects an unknown tool when asking for its paths', function (): void {
        expect(fn () => ConfigCatalog::paths('eslint'))->toThrow(InvalidArgumentException::class);
    });

    it('validates JSON only for JSON file names', function (): void {
        ConfigCatalog::assertPublishable('prettier', '.prettierrc', 'semi: false');

        expect(fn () => ConfigCatalog::assertPublishable('prettier', '.prettierrc.json', 'semi: false'))
            ->toThrow(InvalidArgumentException::class);
    });
});
