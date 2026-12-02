<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sati_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_title');
            $table->date('noted_on')->nullable();
            $table->string('body_feel');
            $table->string('mood_word');
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('private')->default(false);
            $table->text('words')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sati_pages');
    }
};
