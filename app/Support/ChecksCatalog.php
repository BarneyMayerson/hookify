<?php

declare(strict_types=1);

/**
 * Adding a check or a stack: see CONTRIBUTING.md ("Adding a check or a stack").
 * Besides an entry here, a new `ecosystem` value needs the TypeScript `Check` type and the
 * grouping in Projects/Show.vue, and hookify-cli's tests list the commands too.
 */

namespace App\Support;

/**
 * @phpstan-type Check array{
 *     label: string,
 *     ecosystem: 'php'|'js'|'universal',
 *     command: string,
 *     tier: 'primary'|'secondary',
 *     default: bool,
 *     hook: 'pre-commit'|'commit-msg',
 *     requiresConfig: bool,
 *     requiresBinary: bool,
 * }
 */
final class ChecksCatalog
{
    /**
     * A fixed list — the user toggles ready-made checks on/off rather than
     * entering their own commands, so this is code, not a DB table.
     *
     * requiresConfig=true — the check needs its own config file (and,
     * typically, its own dependency in package.json/composer.json) in the
     * target repository — without it the very first commit fails with a
     * configuration error, not a style finding.
     *
     * requiresBinary=true — the check isn't part of the project's
     * node_modules/vendor; it's a standalone binary (e.g. a Go or Rust program)
     * that has to be installed on the system by hand — unlike
     * pint/oxlint/oxfmt, which are guaranteed available via composer/npm
     * on any project on this stack. That's exactly why such checks aren't
     * default: true — on a typical new project's first hookify sync the
     * binary isn't there yet, and the hook would fail every commit with
     * "command not found" instead of providing value.
     *
     * Both flags are a signal for the constructor to show a warning when
     * the check is enabled.
     *
     * @return array<string, Check>
     */
    public static function all(): array
    {
        return [
            'pint' => [
                'label' => 'Laravel Pint',
                'ecosystem' => 'php',
                'command' => 'vendor/bin/pint --dirty --test',
                'tier' => 'primary',
                'default' => true,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => false,
            ],
            'phpstan' => [
                'label' => 'PHPStan',
                'ecosystem' => 'php',
                'command' => 'vendor/bin/phpstan analyse --no-progress',
                'tier' => 'primary',
                'default' => false,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => false,
            ],
            // Mago is one Rust binary with three tools that share one mago.toml. They are three
            // independent checks, so a team can enable only the ones it wants. The Composer
            // package is a thin wrapper that downloads the binary on its first run, which must
            // not happen inside a commit, so it has to be installed on the machine beforehand.
            // Not the same formatter rules as Pint: enabling both makes some code fail one of them.
            'mago-lint' => [
                'label' => 'Mago — lint',
                'ecosystem' => 'php',
                // Staged files only. The severity that fails the commit comes from mago.toml
                // (`minimum-fail-level`, "error" by default), so warnings do not block.
                'command' => 'mago lint --staged',
                'tier' => 'secondary',
                'default' => false,
                'hook' => 'pre-commit',
                // Works with Mago's default rules, so no config is needed to run.
                'requiresConfig' => false,
                'requiresBinary' => true,
            ],
            'mago-fmt' => [
                'label' => 'Mago — format',
                'ecosystem' => 'php',
                // The configured source paths, not only the staged files: --check cannot be
                // combined with --staged, and --staged would rewrite what gets committed.
                'command' => 'mago fmt --check',
                'tier' => 'secondary',
                'default' => false,
                'hook' => 'pre-commit',
                // Without mago.toml there are no source paths, so it silently checks nothing.
                'requiresConfig' => true,
                'requiresBinary' => true,
            ],
            'mago-analyze' => [
                'label' => 'Mago — analyze',
                'ecosystem' => 'php',
                'command' => 'mago analyze --staged',
                'tier' => 'secondary',
                'default' => false,
                'hook' => 'pre-commit',
                // Without mago.toml the analyzer does not know the classes of files that are not
                // staged and reports errors for valid code.
                'requiresConfig' => true,
                'requiresBinary' => true,
            ],
            'oxlint' => [
                'label' => 'OXC — oxlint',
                'ecosystem' => 'js',
                'command' => 'npx --no-install oxlint --deny-warnings',
                'tier' => 'primary',
                'default' => true,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => false,
            ],
            'oxfmt' => [
                'label' => 'OXC — oxfmt',
                'ecosystem' => 'js',
                'command' => 'npx --no-install oxfmt --check .',
                'tier' => 'primary',
                'default' => true,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => false,
            ],
            'eslint' => [
                'label' => 'ESLint',
                'ecosystem' => 'js',
                'command' => 'npx --no-install eslint .',
                'tier' => 'secondary',
                'default' => false,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => false,
            ],
            'prettier' => [
                'label' => 'Prettier',
                'ecosystem' => 'js',
                'command' => 'npx --no-install prettier --check .',
                'tier' => 'secondary',
                'default' => false,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => false,
            ],
            'gitleaks' => [
                'label' => 'Secret scanning (gitleaks)',
                'ecosystem' => 'universal',
                'command' => 'gitleaks protect --staged --redact',
                'tier' => 'primary',
                // An external Go binary, not an npm/composer dependency —
                // can't be a default, or the first sync on a clean machine
                // breaks every commit with "gitleaks: not found".
                'default' => false,
                'hook' => 'pre-commit',
                'requiresConfig' => false,
                'requiresBinary' => true,
            ],
            'commitlint' => [
                'label' => 'Commit message format (commitlint)',
                'ecosystem' => 'universal',
                // $1 — the path to the commit message file, passed by git
                // itself when invoking the commit-msg hook, not by the
                // Hookify CLI.
                'command' => 'npx --no-install commitlint --edit "$1"',
                'tier' => 'primary',
                'default' => false,
                'hook' => 'commit-msg',
                'requiresConfig' => true,
                'requiresBinary' => false,
            ],
        ];
    }

    public static function isValid(string $id): bool
    {
        return array_key_exists($id, self::all());
    }

    /**
     * Ids of checks enabled by default for a new project.
     *
     * @return list<string>
     */
    public static function defaults(): array
    {
        return array_keys(array_filter(
            self::all(),
            static fn (array $check): bool => $check['default'],
        ));
    }

    /**
     * Filters the catalog by the given ids, preserving catalog order (not
     * the order the ids arrived in) — the manifest must be deterministic
     * regardless of row order in project_rules.
     *
     * @param  iterable<string>  $ids
     * @return array<string, Check>
     */
    public static function forIds(iterable $ids): array
    {
        $wanted = collect($ids)->all();

        return array_filter(
            self::all(),
            static fn (string $id): bool => in_array($id, $wanted, true),
            ARRAY_FILTER_USE_KEY,
        );
    }
}
