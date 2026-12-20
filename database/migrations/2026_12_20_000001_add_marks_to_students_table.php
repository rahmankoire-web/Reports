<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('students') && !Schema::hasColumn('students', 'marks')) {
            Schema::table('students', function (Blueprint $table) {
                $table->integer('marks')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'marks')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('marks');
            });
        }
    }
};
