<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_configs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            // Tool id from ConfigCatalog. The target path is derived from the catalog and never stored.
            $table->string('tool', 32);
            // Current revision number; 0 only exists inside the publish transaction.
            $table->unsignedInteger('revision')->default(0);
            $table->timestamps();

            $table->unique(['project_id', 'tool']);
        });

        Schema::create('project_config_revisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_config_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('revision');
            $table->text('content');
            // sha256 of the LF-normalized content; lets the CLI recognise any older revision.
            $table->char('hash', 64);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['project_config_id', 'revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_config_revisions');
        Schema::dropIfExists('project_configs');
    }
};
