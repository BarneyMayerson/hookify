<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Project;
use App\Support\ConfigCatalog;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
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
        return [
            'content' => [
                'required',
                'string',
                // Single source of truth: size in bytes, JSON validity for JSON tools.
                function (string $attribute, mixed $value, Closure $fail): void {
                    try {
                        ConfigCatalog::assertPublishable((string) $this->route('tool'), (string) $value);
                    } catch (InvalidArgumentException $e) {
                        $fail($e->getMessage());
                    }
                },
            ],
        ];
    }
}
