<?php

namespace App\Containers\AppSection\File\Data\Seeders;

use App\Containers\AppSection\File\Actions\CreateFileAction;
use App\Containers\AppSection\File\Transporter\FileTransporter;
use App\Ship\Parents\Seeders\Seeder as ParentSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileSeeder extends ParentSeeder
{
    public function run(): void
    {
        try {
            // Check if the folder exists
            if (!Storage::exists('examples')) {
                throw new \Exception('Folder not found or does not exist!');
            }

            // Retrieve all files from the folder
            $files = Storage::allFiles('examples');

            // Ensure there are files to process
            if (empty($files)) {
                throw new \Exception('No files found in the folder!');
            }

            // Process each file
            foreach ($files as $file) {
                $filePath = Storage::path($file);
                $uploadedFile = new UploadedFile($filePath, File::basename($filePath), File::mimeType($filePath), null, true);
                app(CreateFileAction::class)->run(FileTransporter::fromLocalPath($uploadedFile));
            }
        } catch (\Exception $e) {
            // Handle exceptions by logging the error
            Log::error('Failed to process files: '.$e->getMessage());
        }
    }
}
