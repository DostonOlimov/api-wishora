<?php

namespace App\Containers\AppSection\File\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

class UploadJustFilesRequest extends ParentRequest
{
    protected array $access = [
        'permissions' => '',
        'roles' => '',
    ];

    protected array $decode = [
        // 'id',
    ];

    protected array $urlParameters = [
        // 'id',
    ];

    public function rules(): array
    {
        return [
            'files' => ['required', 'array'],
            'files.*' => 'file|mimetypes:'.implode(',', config('appSection-file.just_available_mimes')).'|max:'.config('appSection-file.max_file_size'),
            'step_id' => ['required', 'integer'],
        ];
    }

    public function authorize(): bool
    {
        return $this->check([
            'hasAccess',
        ]);
    }
}
