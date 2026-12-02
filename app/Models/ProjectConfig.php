<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\ConfigCatalog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class ProjectConfig extends Model
{
    /**
     * The file name in use: the chosen one, or the tool's default when none was chosen
     * (or the chosen one is no longer in the catalog).
     */
    public function effectivePath(): string
    {
        return $this->path !== null && ConfigCatalog::hasPath($this->tool, $this->path)
            ? $this->path
            : ConfigCatalog::defaultPath($this->tool);
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return HasMany<ProjectConfigRevision, $this>
     */
    public function revisions(): HasMany
    {
        return $this->hasMany(ProjectConfigRevision::class);
    }

    /**
     * The newest revision; revision numbers only grow, so it is always the current one.
     *
     * @return HasOne<ProjectConfigRevision, $this>
     */
    public function current(): HasOne
    {
        return $this->hasOne(ProjectConfigRevision::class)->latestOfMany('revision');
    }
}
