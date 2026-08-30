<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('section_number');   // e.g. "3.2"
            $table->string('title');
            $table->string('slug');
            $table->string('subtitle')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->longText('content_html')->nullable();
            $table->longText('example_html')->nullable();
            $table->timestamps();

            $table->unique(['course_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
