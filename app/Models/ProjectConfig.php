<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProjectConfig extends Model
{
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
