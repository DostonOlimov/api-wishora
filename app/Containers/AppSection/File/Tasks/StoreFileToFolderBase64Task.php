<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\Application\Models\Application;
use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Containers\AppSection\File\Transporter\FileTransporter;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreFileToFolderBase64Task extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    )
    {
    }

    public function run($fileBase64, Application $application): ?array
    {
        if (!isset($fileBase64['FILE_BASE64']))
            return null;

        $base64Data = base64_decode($fileBase64['FILE_BASE64']);
        if (!$base64Data)
            return null;

        $org_file_name = $fileBase64['FILE_NAME'];

        $org_ext = explode('.', $org_file_name);
        $fileExtension = end($org_ext);
        $code = Str::uuid()->toString();
        $filePath = File::MODEL_TYPE_APPLICATION . '/' . date('Y/m/d/') . "$application->id/$org_file_name";

        makeDirectoryWithPermissions($filePath); // papka yaratish va permission berish

        $fullFilePath = Storage::disk('files')->path($filePath);

        if (Storage::disk('files')->put($filePath, $base64Data)) {
            info('file saved', [$fullFilePath]);
        } else {
            info('didnt saved', [$fullFilePath]);
        }
        $mimeType = mime_content_type($fullFilePath);
        $fileSize = filesize($fullFilePath);

        return [
            'code' => $code,
            'original_name' => $org_file_name,
            'mime_type' => $mimeType,
            'extension' => $fileExtension,
            'size' => $fileSize,
            'path' => $filePath
        ];
    }
}
