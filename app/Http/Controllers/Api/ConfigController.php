<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Models\ProjectConfig;
use App\Models\ProjectConfigRevision;
use App\Support\ConfigCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

// Route::get('/configs', ConfigController::class);
class ConfigController
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('project');

        // Catalog order, not DB insertion order.
        $order = array_flip(array_keys(ConfigCatalog::all()));

        $configs = $project->configs()
            ->with('revisions')
            ->get()
            ->filter(fn (ProjectConfig $config): bool => ConfigCatalog::has($config->tool))
            ->sortBy(fn (ProjectConfig $config): int => $order[$config->tool])
            ->map(function (ProjectConfig $config): array {
                /** @var ProjectConfigRevision $current */
                $current = $config->revisions->firstWhere('revision', $config->revision)
                    ?? throw new LogicException("Missing revision {$config->revision} for config {$config->id}.");

                return [
                    'tool' => $config->tool,
                    'path' => $config->effectivePath(),
                    'revision' => $config->revision,
                    'hash' => $current->hash,
                    // Hashes of every earlier revision: lets the CLI tell "outdated" from "edited by hand".
                    'known_hashes' => $config->revisions
                        ->where('revision', '<', $config->revision)
                        ->pluck('hash')
                        ->unique()
                        ->values()
                        ->all(),
                    'content' => $current->content,
                ];
            })
            ->values();

        return response()->json(['configs' => $configs]);
    }
}
