<?php

namespace App\Containers\AppSection\File\Jobs;

use App\Containers\AppSection\File\Models\FileHistory;
use App\Ship\Parents\Jobs\Job as ParentJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class MakeFileHistoryJob extends ParentJob
 {
    protected array $data;
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function handle(): void
    {
        FileHistory::query()->create($this->data);
    }
 }
