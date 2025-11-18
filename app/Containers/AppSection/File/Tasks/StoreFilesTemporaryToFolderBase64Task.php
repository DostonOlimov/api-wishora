<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\Application\Models\Application;
use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreFilesTemporaryToFolderBase64Task extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    )
    {
    }

    public function run(array $fileBase64, $identification, $index): ?string
    {
        if (!isset($fileBase64['FILE_BASE64']))
            return null;

        $base64Data = base64_decode($fileBase64['FILE_BASE64']);
        if (!$base64Data)
            return null;

        $org_file_name = $fileBase64['FILE_NAME'];

        $filePath = 'temp_files/' . date('Y/m/d/') . "$identification/$index/$org_file_name";

        makeDirectoryWithPermissions($filePath); // papka yaratish va permission berish

        $fullFilePath = Storage::disk('files')->path($filePath);

        if (Storage::disk('files')->put($filePath, $base64Data)) {
            info('file saved', [$fullFilePath]);
        } else {
            info('didnt saved', [$fullFilePath]);
        }

        return $filePath;

    }
}
