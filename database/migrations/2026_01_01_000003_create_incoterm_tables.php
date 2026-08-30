<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoterm_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('name');        // "Nhóm 1: Vận tải đa phương thức"
            $table->string('color')->default('blue'); // dùng để tô màu badge nhóm
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('incoterm_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incoterm_group_id')->constrained()->cascadeOnDelete();
            $table->string('code');   // EXW, FOB, CIF...
            $table->string('name');   // Ex Works, Free On Board...
            $table->string('meaning');
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoterm_rows');
        Schema::dropIfExists('incoterm_groups');
    }
};
