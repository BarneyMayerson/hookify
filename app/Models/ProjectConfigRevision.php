<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectConfigRevision extends Model
{
    // Revisions are immutable, so there is no updated_at column.
    public const UPDATED_AT = null;

    /**
     * @return BelongsTo<ProjectConfig, $this>
     */
    public function config(): BelongsTo
    {
        return $this->belongsTo(ProjectConfig::class, 'project_config_id');
    }
}
