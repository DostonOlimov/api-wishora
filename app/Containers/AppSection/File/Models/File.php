<?php

namespace App\Containers\AppSection\File\Models;

use App\Containers\AppSection\Application\Models\Application;
use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Reader\Xls\MD5;

class File extends ParentModel
{
    use SoftDeletes;

    const MODEL_TYPE_APPLICATION = 'Application';
    const MODEL_TYPE_PRODUCT = 'Product';
    const MODEL_TYPE_IDENTIFICATION = 'Identification';
    const MODEL_TYPE_LABORATORY_RESPONSE = 'LaboratoryResponse';
    const MODEL_TYPE_CERTIFICATE_DECISION = 'CertificateDecision';
    const MODEL_TYPE_CERTIFICATE = 'Certificate';
    const MODEL_TYPE_JUST_UPLOAD = 'JustUpload';

    const MODEL_TYPE_APPLICATION_COMMENT = 'ApplicationComment';

    const SOURCE_UPLOADED = 'uploaded';
    const SOURCE_GENERATED = 'generated';

    const TYPE_FROM_CLIENT = 0; // bojxona yoki tris dan kelgan fayllar
    const TYPE_FROM_EXECUTOR = 1; // moderator tomonidan yuklangan fayllar
    const TYPE_FOR_VIDEO_INSTRUCTION = 100; // video instruction uchun yuklangan fayllar
    const TYPE_ANALYSIS = 2; // analitika bosqichi
    const TYPE_DECISION = 3; // qaror yaratish  bosqichi
    const TYPE_IDENTIFICATION = 4; // identifikatsiya bosqichi
    const TYPE_TESTING_PROGRAM = 5; // sinov dasturi bosqichi
    const TYPE_MANUFACTURING = 7; // ishlab chiqarishni tekshirish bosqichi
    const TYPE_CERTIFICATE_DECISION = 8; // sertifikat qarori bosqichi
    const TYPE_CERTIFICATE_CONFIRM = 9; // certifikat bosqichi
    const TYPE_REJECT = 11; // bokor qilish bosqichi
    const TYPE_AFTER_INSTALLATION = 13; // posle ustanovka bosqichi
    const TYPE_FEW_QUANTITY = 15; // ihslab chiqarishni tekshirish bosqichi
    const TYPE_DECLARATION_DECISION = 23;

    const TYPE_APPLICATION_COMMENT = 25;

    //EXTENSION
    const EXTENSION_PDF = 'pdf';
    const EXTENSION_DOCX = 'docx';

    //statuses
    const STATUS_CREATED = 0;
    const STATUS_UPDATED = 1;
    const STATUS_AFTER_UPDATE = 2;
    const STATUS_PDF_GENERATED = 10;
    /**
     * A resource key to be used in the serialized responses.
     */
    protected string $resourceKey = 'File';

    protected $fillable = [
        'code',
        'original_name',
        'mime_type',
        'extension',
        'size',
        'path',
        'model_type',
        'model_id',
        'source',
        'type',
        'number',
        'number_date',
        'status',
        'created_by',
        'updated_by',
        'application_step_id',
        'in_queue',
    ];

    protected $casts = [
        'code' => 'string',
        'size' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->code = Str::uuid();
        });
        self::deleted(function (self $file) {
            if (Storage::exists($file->path)) {
                Storage::delete($file->path);
            }
        });
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function application(): MorphTo
    {
        return $this->morphTo('model');
    }

    public function laboratory_response(): MorphTo
    {
        return $this->morphTo('model');
    }

    public function pdfPath(): string
    {
        return
            pathinfo($this->path, PATHINFO_DIRNAME)
            . '/'
            . pathinfo($this->path, PATHINFO_FILENAME)
            . '.pdf';
    }

    public function scopeDecisionType($query): void
    {
        $query->where('type', self::TYPE_DECISION);
    }


}
