<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Project;
use App\Models\ProjectConfig;
use App\Models\ProjectConfigRevision;
use App\Support\ConfigCatalog;
use Illuminate\Support\Facades\DB;

final class PublishConfig
{
    /**
     * Publishes new content for a tool config. Identical content is a no-op,
     * so the revision number only moves when the file really changes.
     *
     * @throws \InvalidArgumentException
     */
    public function __invoke(Project $project, string $tool, string $content): ProjectConfig
    {
        ConfigCatalog::assertPublishable($tool, $content);

        $content = ConfigCatalog::normalize($content);
        $hash = ConfigCatalog::hash($content);

        return DB::transaction(function () use ($project, $tool, $content, $hash): ProjectConfig {
            $config = ProjectConfig::query()
                ->where('project_id', $project->id)
                ->where('tool', $tool)
                ->lockForUpdate()
                ->first()
                ?? ProjectConfig::create(['project_id' => $project->id, 'tool' => $tool, 'revision' => 0]);

            /** @var ProjectConfigRevision|null $latest */
            $latest = $config->revisions()->where('revision', $config->revision)->first();

            if ($latest?->hash === $hash) {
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
