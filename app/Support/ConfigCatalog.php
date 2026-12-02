<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;
use JsonException;

/**
 * Fixed allowlist of config files Hookify may sync into a repository: for each tool, the file
 * names it reads (always in the repository root), each with the format used to validate it.
 *
 * Only formats that tools read as data may be listed. A config that is executed as code
 * (*.js, *.ts, *.php and similar) must never be added: it would run on every developer's machine.
 * The first path of a tool is its default. Keys should match the tool ids in ChecksCatalog, and
 * hookify-cli carries a copy of this table, so change both together.
 */
final class ConfigCatalog
{
    public const int MAX_BYTES = 65536;

    /**
     * @return array<string, array{paths: array<string, 'json'|'text'>}>
     */
    public static function all(): array
    {
        return [
            'pint' => ['paths' => ['pint.json' => 'json']],
            'phpstan' => ['paths' => [
                'phpstan.neon' => 'text',
                'phpstan.neon.dist' => 'text',
                'phpstan.dist.neon' => 'text',
            ]],
            // oxlint accepts comments in its JSON config, so it is not validated as strict JSON.
            'oxlint' => ['paths' => [
                '.oxlintrc.json' => 'text',
                '.oxlintrc.jsonc' => 'text',
            ]],
            'gitleaks' => ['paths' => ['.gitleaks.toml' => 'text']],
            'prettier' => ['paths' => [
                '.prettierrc.json' => 'json',
                '.prettierrc' => 'text', // JSON or YAML
                '.prettierrc.yaml' => 'text',
                '.prettierrc.yml' => 'text',
                '.prettierrc.json5' => 'text',
                '.prettierrc.toml' => 'text',
            ]],
            'commitlint' => ['paths' => [
                '.commitlintrc.json' => 'json',
                '.commitlintrc' => 'text', // JSON or YAML
                '.commitlintrc.yaml' => 'text',
                '.commitlintrc.yml' => 'text',
            ]],
        ];
    }

    public static function has(string $tool): bool
    {
        return array_key_exists($tool, self::all());
    }

    /**
     * @return list<string>
     */
    public static function paths(string $tool): array
    {
        return array_keys(
            self::all()[$tool]['paths'] ?? throw new InvalidArgumentException("Unknown config tool [{$tool}]."),
        );
    }

    public static function defaultPath(string $tool): string
    {
        return self::paths($tool)[0];
    }

    public static function hasPath(string $tool, string $path): bool
    {
        return isset(self::all()[$tool]['paths'][$path]);
    }

    /**
     * LF line endings and exactly one trailing newline. Form input arrives with the final
     * newline stripped by the TrimStrings middleware, and config files should end with one.
     */
    public static function normalize(string $content): string
    {
        return rtrim(str_replace("\r\n", "\n", $content), "\n")."\n";
    }

    public static function hash(string $content): string
    {
        return hash('sha256', self::normalize($content));
    }

    public static function assertPublishable(string $tool, string $path, string $content): void
    {
        if (! self::has($tool)) {
            throw new InvalidArgumentException("Unknown config tool [{$tool}].");
        }

        if (! self::hasPath($tool, $path)) {
            throw new InvalidArgumentException("[{$path}] is not a config file name for [{$tool}].");
        }

        if (trim($content) === '') {
            throw new InvalidArgumentException('Config content must not be empty.');
        }

        if (strlen($content) > self::MAX_BYTES) {
            throw new InvalidArgumentException('Config content exceeds '.self::MAX_BYTES.' bytes.');
        }

        if (self::all()[$tool]['paths'][$path] === 'json') {
            try {
                json_decode($content, flags: JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                throw new InvalidArgumentException("Config [{$path}] is not valid JSON: {$e->getMessage()}", previous: $e);
            }
        }
    }
}
