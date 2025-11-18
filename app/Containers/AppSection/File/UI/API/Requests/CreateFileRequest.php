<?php

namespace App\Containers\AppSection\File\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;
use Illuminate\Validation\Rule;

class CreateFileRequest extends ParentRequest
{
    protected array $access = [
        'permissions' => '',
        'roles' => '',
    ];

    protected array $decode = [
         'model_id',
    ];

    protected array $urlParameters = [
        // 'id',
    ];

    public function rules(): array
    {
        return [
            'files' => ['required', 'array'],
            'files.*' => 'file|mimetypes:'.implode(',', config('appSection-file.available_mimes')).'|max:'.config('appSection-file.max_file_size'),
            'model_type' => ['required', 'string', 'in:'.implode(',', config('appSection-file.model_types'))],
            'model_id' => ['required', 'integer'],
            'step_id' => ['required', 'integer', Rule::in(config('appSection-file.steps_ids'))],
            'application_step_id' => ['nullable', 'integer', 'exists:App\Containers\AppSection\Application\Models\ApplicationStep,id'],
        ];
    }

    public function authorize(): bool
    {
        return $this->check([
            'hasAccess',
        ]);
    }
}
