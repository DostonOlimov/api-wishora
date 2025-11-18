<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Transporter\FileTransporter;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreFileToFolderTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    ) {}

    public function run(UploadedFile $file, $params): FileTransporter
    {
        $md5Hash = md5_file($file->getPathname());
        $code = Str::uuid()->toString();
        $extension = $file->getClientOriginalExtension();
        $mimeType = $file->getClientMimeType();
        $size = $file->getSize();
        $originalName = $file->getClientOriginalName();
        $fileName = $code.'.'.$extension;
        $filePath = $params['model_type'] . '/' . date('Y/m/d/') . $params['model_id'] . "/$fileName";

        $path = Storage::disk('files')->path($filePath);
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }
        Storage::disk('files')->put($filePath, $file->getContent());

        $result = [
            'code' => $code,
            'md5sum' => $md5Hash,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'extension' => $extension,
            'size' => $size,
            'path' => $filePath,
            'file' => $file,
        ];

        return FileTransporter::from($result);
    }
}
