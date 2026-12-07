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

    it('rejects an unknown tool when asking for its paths', function () {
        expect(fn () => ConfigCatalog::paths('eslint'))->toThrow(InvalidArgumentException::class);
    });

    it('normalizes and hashes exactly like hookify-cli', function (string $input, string $expected, string $hash): void {
        // The same vectors are pinned in hookify-cli (test/configs-plan.test.js). They must pass
        // unchanged on both sides, or the two implementations have drifted.
        expect(ConfigCatalog::normalize($input))->toBe($expected)
            ->and(ConfigCatalog::hash($input))->toBe($hash);
    })->with([
        'no trailing newline' => ['a', "a\n", '87428fc522803d31065e7bce3cf03fe475096631e5e07bbd7a0fde60c4cf25c7'],
        'one trailing newline' => ["a\n", "a\n", '87428fc522803d31065e7bce3cf03fe475096631e5e07bbd7a0fde60c4cf25c7'],
        'extra trailing newlines' => ["a\n\n\n", "a\n", '87428fc522803d31065e7bce3cf03fe475096631e5e07bbd7a0fde60c4cf25c7'],
        'empty' => ['', "\n", '01ba4719c80b6fe911b091a7c05124b64eeece964e09c058ef8f9805daca546b'],
        'only newlines' => ["\n\n", "\n", '01ba4719c80b6fe911b091a7c05124b64eeece964e09c058ef8f9805daca546b'],
        'CRLF' => ["a\r\nb\r\n", "a\nb\n", '911169ddaaf146aff539f58c26c489af3b892dff0fe283c1c264c65ae5aa59a2'],
        'CRLF with extra trailing newlines' => ["a\r\nb\r\n\r\n\r\n", "a\nb\n", '911169ddaaf146aff539f58c26c489af3b892dff0fe283c1c264c65ae5aa59a2'],
        'inner blank lines are kept' => ["a\n\nb", "a\n\nb\n", '770423513bd0765c18e500000baec91976bcd8267a245437b32572665c6ac370'],
        'trailing spaces are kept' => ["  a  \n", "  a  \n", '6baa90aeed94857b310dc08d43fcb8d3452b6fa24eb7ea5f6d65797f02f7b42a'],
        'space-only last line is kept' => ["a \n \n", "a \n \n", 'a7e7834cee1bde10a7d5cabd01c2bfc5e63bda2f339fa897bb043a0240ada7e0'],
        'lone CR is not a line ending' => ["a\r", "a\r\n", '8e4621379786ef42a4fec155cd525c291dd7db3c1fde3478522f4f61c03fd1bd'],
        'non-ASCII' => ["é\n", "é\n", 'edd3a863872a04239eb29ad4bc12fc892b3d4ae57cc7e786a3697816f8e141c2'],
    ]);

    it('validates JSON only for JSON file names', function (): void {
        ConfigCatalog::assertPublishable('prettier', '.prettierrc', 'semi: false');

        expect(fn () => ConfigCatalog::assertPublishable('prettier', '.prettierrc.json', 'semi: false'))
            ->toThrow(InvalidArgumentException::class);
    });
});
