<?php

namespace App\Containers\AppSection\File\Transporter;

use App\Containers\AppSection\File\UI\API\Requests\CreateFileRequest;
use App\Ship\Parents\Transporters\Transporter;
use Illuminate\Http\UploadedFile;

class FileTransporter extends Transporter
{
    public function __construct(
        public UploadedFile $file,
        public string $code,
        public string $original_name,
        public string $mime_type,
        public string $extension,
        public string $size,
        public string $path,
    ) {}

    public static function fromCreateFileRequest(UploadedFile $file): FileTransporter
    {
        return new self($file, '', '', '', '', '', '');
    }

    public static function fromLocalPath(UploadedFile $file): FileTransporter
    {
        return new self($file, '', '', '', '', '', '');
    }
}
