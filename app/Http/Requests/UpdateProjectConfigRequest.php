<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Project;
use App\Support\ConfigCatalog;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class UpdateProjectConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Project $project */
        $project = $this->route('project');

        return $project->user_id === $this->user()?->id;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $tool = (string) $this->route('tool');

        return [
            // Optional: when it is missing, the name already chosen for this tool stays.
            'path' => ['nullable', 'string', Rule::in(ConfigCatalog::has($tool) ? ConfigCatalog::paths($tool) : [])],
            'content' => [
                'required',
                'string',
                // Single source of truth: size in bytes, JSON validity for JSON file names.
                function (string $attribute, mixed $value, Closure $fail) use ($tool): void {
                    $path = $this->targetPath($tool);

                    // An invalid name is reported by the path rule.
                    if (! ConfigCatalog::hasPath($tool, $path)) {
                        return;
                    }

                    try {
                        ConfigCatalog::assertPublishable($tool, $path, (string) $value);
                    } catch (InvalidArgumentException $e) {
                        $fail($e->getMessage());
                    }
                },
            ],
        ];
    }

    private function targetPath(string $tool): string
    {
        $path = $this->input('path');

        if (is_string($path) && $path !== '') {
            return $path;
        }

        /** @var Project $project */
        $project = $this->route('project');

        return $project->configs()->where('tool', $tool)->first()?->effectivePath()
            ?? ConfigCatalog::defaultPath($tool);
    }
}
