<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;
use JsonException;

/**
 * Fixed allowlist of config files Hookify may sync into a repository.
 * Keys should match the tool ids in ChecksCatalog; order here is the response order.
 */
final class ConfigCatalog
{
    public const int MAX_BYTES = 65536;

    /**
     * @return array<string, array{path: string, format: 'json'|'text'}>
     */
    public static function all(): array
    {
        return [
            'pint' => ['path' => 'pint.json', 'format' => 'json'],
            'phpstan' => ['path' => 'phpstan.neon', 'format' => 'text'],
            // oxlint accepts comments in its config, so it is not validated as strict JSON.
            'oxlint' => ['path' => '.oxlintrc.json', 'format' => 'text'],
            'gitleaks' => ['path' => '.gitleaks.toml', 'format' => 'text'],
        ];
    }

    public static function has(string $tool): bool
    {
        return array_key_exists($tool, self::all());
    }

    public static function path(string $tool): string
    {
        return self::all()[$tool]['path']
            ?? throw new InvalidArgumentException("Unknown config tool [{$tool}].");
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

    public static function assertPublishable(string $tool, string $content): void
    {
        if (! self::has($tool)) {
            throw new InvalidArgumentException("Unknown config tool [{$tool}].");
        }

        if (trim($content) === '') {
            throw new InvalidArgumentException('Config content must not be empty.');
        }

        if (strlen($content) > self::MAX_BYTES) {
            throw new InvalidArgumentException('Config content exceeds '.self::MAX_BYTES.' bytes.');
        }

        if (self::all()[$tool]['format'] === 'json') {
            try {
                json_decode($content, flags: JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                throw new InvalidArgumentException("Config for [{$tool}] is not valid JSON: {$e->getMessage()}", previous: $e);
            }
        }
    }
}
