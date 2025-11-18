<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
         Schema::create('dream.dreams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('dream_type_id')->constrained('dream.dream_types')->onDelete('cascade');
            $table->string('title');
            $table->text('content')->nullable();
            $table->enum('status', ['pending','in_progress','completed','failed'])->default('pending');
            $table->enum('visibility', ['public','followers','private'])->default('public');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Pivot table for multiple categories
        Schema::create('dream.category_dreams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dream_id')->constrained('dream.dreams')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('dream.dream_categories')->onDelete('cascade');
            $table->unique(['dream_id','category_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dream.dream_category');
        Schema::dropIfExists('dream.dreams');
    }
};
