<?php

declare(strict_types=1);

use App\Support\ChecksCatalog;

describe('Mago checks', function (): void {
    it('are three independent secondary PHP pre-commit checks', function (string $id): void {
        $check = ChecksCatalog::all()[$id];

        expect($check['ecosystem'])->toBe('php')
            ->and($check['tier'])->toBe('secondary')
            ->and($check['hook'])->toBe('pre-commit');
    })->with(['mago-lint', 'mago-fmt', 'mago-analyze']);

    it('run the mago binary from the PATH and are never enabled by default', function (string $id): void {
        $check = ChecksCatalog::all()[$id];

        // A standalone binary: on a fresh machine it is not there yet, and the Composer wrapper
        // would download it during the first commit.
        expect($check['requiresBinary'])->toBeTrue()
            ->and($check['default'])->toBeFalse()
            ->and($check['command'])->toStartWith('mago ')
            ->and(ChecksCatalog::defaults())->not->toContain($id);
    })->with(['mago-lint', 'mago-fmt', 'mago-analyze']);

    it('use the commands measured against mago 1.65', function (): void {
        $checks = ChecksCatalog::all();

        expect($checks['mago-lint']['command'])->toBe('mago lint --staged')
            // --check cannot be combined with --staged, and --staged rewrites what is committed.
            ->and($checks['mago-fmt']['command'])->toBe('mago fmt --check')
            ->and($checks['mago-analyze']['command'])->toBe('mago analyze --staged');
    });

    it('declare which checks need a mago.toml', function (): void {
        $checks = ChecksCatalog::all();

        // Lint works with the default rules; the formatter checks nothing and the analyzer
        // reports false errors without the configured source paths.
        expect($checks['mago-lint']['requiresConfig'])->toBeFalse()
            ->and($checks['mago-fmt']['requiresConfig'])->toBeTrue()
            ->and($checks['mago-analyze']['requiresConfig'])->toBeTrue();
    });

    it('keep the PHP checks together, in catalog order', function (): void {
        $ids = array_keys(ChecksCatalog::forIds(['oxlint', 'mago-analyze', 'pint', 'mago-lint', 'phpstan', 'mago-fmt']));

        expect($ids)->toBe(['pint', 'phpstan', 'mago-lint', 'mago-fmt', 'mago-analyze', 'oxlint']);
    });
});
