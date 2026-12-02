<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Project;
use App\Models\ProjectConfig;
use App\Support\ConfigCatalog;
use Illuminate\Support\Facades\DB;

final class PublishConfig
{
    /**
     * Publishes new content for a tool config. Identical content is a no-op, so the revision
     * number only moves when the file really changes.
     *
     * $path is the file name to use. Null keeps the one already chosen, or the tool's default
     * for a config that does not exist yet. Changing only the name saves it without a new revision.
     *
     * @throws \InvalidArgumentException
     */
    public function __invoke(Project $project, string $tool, string $content, ?string $path = null): ProjectConfig
    {
        return DB::transaction(function () use ($project, $tool, $content, $path): ProjectConfig {
            $config = ProjectConfig::query()
                ->where('project_id', $project->id)
                ->where('tool', $tool)
                ->lockForUpdate()
                ->first();

            $target = $path ?? $config?->effectivePath() ?? ConfigCatalog::defaultPath($tool);
            ConfigCatalog::assertPublishable($tool, $target, $content);

            $content = ConfigCatalog::normalize($content);
            $hash = ConfigCatalog::hash($content);

            $config ??= ProjectConfig::create(['project_id' => $project->id, 'tool' => $tool, 'revision' => 0]);
            $config->path = $target;

            $latest = $config->revisions()->where('revision', $config->revision)->first();

            if ($latest?->hash === $hash) {
                // Same content: no new revision, but a changed file name still has to be saved.
                $config->save();

                return $config;
            }

            $config->revision++;
            $config->save();

            $config->revisions()->create([
                'revision' => $config->revision,
                'content' => $content,
                'hash' => $hash,
            ]);

            return $config;
        });
    }
}
