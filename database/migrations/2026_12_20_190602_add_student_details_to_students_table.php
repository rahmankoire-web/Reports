<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'admission_no' => fn($table) => $table->string('admission_no')->nullable()->unique(),
            'date_of_birth' => fn($table) => $table->date('date_of_birth')->nullable(),
            'gender' => fn($table) => $table->string('gender')->nullable(),
            'address' => fn($table) => $table->text('address')->nullable(),
            'parent_name' => fn($table) => $table->string('parent_name')->nullable(),
            'parent_phone' => fn($table) => $table->string('parent_phone')->nullable(),
        ];

        foreach ($columns as $name => $definition) {
            if (!Schema::hasColumn('students', $name)) {
                Schema::table('students', function (Blueprint $table) use ($definition) {
                    $definition($table);
                });
            }
        }
    }

    public function down(): void
    {
        // Preserve existing student data.
    }
};
