<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('dream.dream_reactions', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('dream_id')->constrained('dream.dreams')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('reaction', ['belive','doubte']);
            $table->timestamps();

            $table->unique(['dream_id','user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dream.dream_reactions');
    }
};
