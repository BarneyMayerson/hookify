<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_configs', function (Blueprint $table): void {
            // The file name chosen for this tool; null means the tool's default name.
            $table->string('path', 64)->nullable()->after('tool');
        });
    }

    public function down(): void
    {
        Schema::table('project_configs', function (Blueprint $table): void {
            $table->dropColumn('path');
        });
    }
};
