<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50);
            $table->string('model_type');
            $table->integer('model_id');
            $table->string('source'); // downloaded or only-office generated
            $table->integer('type'); // document type
            $table->string('number')->nullable(); // generated document ID number
            $table->string('original_name');
            $table->string('extension');
            $table->string('mime_type');
            $table->string('size');
            $table->string('path');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
