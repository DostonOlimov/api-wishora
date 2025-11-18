<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Full path for storing file. It is located in storage path app folder.
    |--------------------------------------------------------------------------
    | Example: path/for/store/files.
    | If you want to store file in public folder change path it "public/files"
    */
    'path' => 'files',

    /*
    |--------------------------------------------------------------------------
    | Available mime types for upload to server
    |--------------------------------------------------------------------------
    |
    */
    'available_mimes' => [
        'application/pdf',
        'application/epub+zip',
        'image/jpeg',
        'application/x-zip-compressed',
        'application/zip',
        'image/png',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.ms-excel',
        'application/vnd.ms-excel.sheet.macroEnabled.12',
        'application/vnd.ms-excel.sheet.macroEnabled.12',
        'application/vnd.ms-excel.template.macroEnabled.12',
        'application/vnd.ms-excel.template.macroEnabled.12',
        'application/vnd.ms-excel.addin.macroEnabled.12',
        'application/vnd.ms-excel.sheet.binary.macroEnabled.12',
        'application/vnd.ms-excel.sheet.macroEnabled.12',
        'application/vnd.ms-excel.template.macroEnabled.12',
        'application/vnd.ms-word.document.macroenabled.12'
    ],

    'just_available_mimes' => [
        'application/pdf',
        'image/jpeg',
        'application/zip',
        'image/png',
        'video/mp4',
        'video/mpeg',
        'video/webm',
        'video/3gpp',
        'video/x-msvideo',
    ],

    /*
    |--------------------------------------------------------------------------
    | Max file size to upload
    |--------------------------------------------------------------------------
    | NOTE! Need change php-fpm.ini and php.ini upload_max_filesize = 500M and post_max_size = 512MB
    */
    'max_file_size' => 512000, // max 500MB
    'model_types' => ['Application', 'Product', 'LaboratoryResponse', 'CertificateDecision', 'Certificate','ApplicationComment'], // max 500MB
    'steps_ids' => [2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,25]
];
