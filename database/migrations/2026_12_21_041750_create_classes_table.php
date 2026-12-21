<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('stream')->nullable();
            $table->string('academic_year')->nullable();
            $table->unsignedTinyInteger('level');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['name', 'stream']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
