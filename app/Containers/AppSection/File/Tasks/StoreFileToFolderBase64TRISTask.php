<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\Application\Models\Application;
use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreFileToFolderBase64TRISTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    ) {}

    public function run($fileBase64, Application $application): array
    {

        $base64Data = base64_decode($fileBase64);
        if (preg_match('/^data:(.*?);base64,/', $fileBase64, $matches)) {
            $mimeType = $matches[1]; // Return the MIME type from the header
        } else{
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($base64Data);
        }
        $mimeToExt = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
            'image/gif' => 'gif',
            'application/msword' => 'doc',
            'application/octet-stream' => 'zip',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        ];
        $fileExtension = $mimeToExt[$mimeType]??'zip';

        $code = Str::uuid();
        $fileName = uniqid().'.'.$fileExtension;
        $filePath =  File::MODEL_TYPE_APPLICATION . '/' . date('Y/m/d/') . "$application->id/$fileName";
        Storage::disk('files')->put($filePath, $base64Data);
        $fullFilePath = Storage::disk('files')->path($filePath);
        $mimeType = mime_content_type($fullFilePath);
        $fileSize = filesize($fullFilePath);

        return [
            'code' => $code,
            'original_name' => $fileName,
            'mime_type' => $mimeType,
            'extension' => $fileExtension,
            'size' => $fileSize,
            'path' => $filePath
        ];
    }
}
