<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable();
            }

            if (!Schema::hasColumn('students', 'gender')) {
                $table->string('gender')->nullable();
            }

            if (!Schema::hasColumn('students', 'address')) {
                $table->text('address')->nullable();
            }

            if (!Schema::hasColumn('students', 'guardian_name')) {
                $table->string('guardian_name')->nullable();
            }

            if (!Schema::hasColumn('students', 'guardian_phone')) {
                $table->string('guardian_phone')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'gender',
                'address',
                'guardian_name',
                'guardian_phone',
            ]);
        });
    }
};
