<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\PublishConfig;
use App\Http\Requests\UpdateProjectConfigRequest;
use App\Models\Project;
use App\Support\ConfigCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectConfigController extends Controller
{
    public function index(Request $request, Project $project): Response
    {
        $this->authorizeOwner($request, $project);

        $published = $project->configs()->with('current')->get()->keyBy('tool');

        return Inertia::render('Projects/Configs', [
            'project' => ['id' => $project->id, 'name' => $project->name],
            'maxBytes' => ConfigCatalog::MAX_BYTES,
            // Every catalog tool is listed, published or not, in catalog order.
            'configs' => collect(ConfigCatalog::all())
                ->map(fn (array $meta, string $tool): array => [
                    'tool' => $tool,
                    // The file names the owner can choose from, and the one in use.
                    'paths' => array_keys($meta['paths']),
                    'path' => $published->get($tool)?->effectivePath() ?? ConfigCatalog::defaultPath($tool),
                    'revision' => $published->get($tool)?->revision,
                    'content' => $published->get($tool)?->current->content ?? '',
                ])
                ->values(),
        ]);
    }

    public function update(
        UpdateProjectConfigRequest $request,
        Project $project,
        string $tool,
        PublishConfig $publish,
    ): RedirectResponse {
        $publish($project, $tool, $request->validated('content'), $request->validated('path'));

        return back();
    }

    public function destroy(Request $request, Project $project, string $tool): RedirectResponse
    {
        $this->authorizeOwner($request, $project);

        // Revisions go with it (cascade). The CLI simply stops receiving this config.
        $project->configs()->where('tool', $tool)->delete();

        return back();
    }

    private function authorizeOwner(Request $request, Project $project): void
    {
        abort_unless($project->user_id === $request->user()?->id, 403);
    }
}
