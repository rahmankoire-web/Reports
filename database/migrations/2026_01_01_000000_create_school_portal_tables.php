<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void {
  if(!Schema::hasTable('teachers')){
   Schema::create('teachers', function(Blueprint $t){
    $t->id(); $t->string('name'); $t->string('email')->unique()->nullable();
    $t->string('phone')->nullable(); $t->string('subject')->nullable();
    $t->string('qualification')->nullable(); $t->string('staff_id')->unique()->nullable();
    $t->enum('status',['active','inactive'])->default('active'); $t->timestamps();
   });
  }
  if(!Schema::hasTable('classes')){
   Schema::create('classes', function(Blueprint $t){
    $t->id(); $t->string('name'); $t->string('stream')->nullable();
    $t->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
    $t->timestamps();
   });
  }
  if(!Schema::hasTable('students')){
   Schema::create('students', function(Blueprint $t){
    $t->id(); $t->string('first_name'); $t->string('last_name');
    $t->string('admission_no')->unique(); $t->string('gender')->nullable();
    $t->date('dob')->nullable(); $t->string('phone')->nullable();
    $t->string('guardian_name')->nullable(); $t->string('guardian_phone')->nullable();
    $t->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
    $t->enum('status',['active','alumni','suspended'])->default('active');
    $t->timestamps();
   });
  }
  if(!Schema::hasTable('subjects')){
   Schema::create('subjects', function(Blueprint $t){
    $t->id(); $t->string('name'); $t->string('code')->unique()->nullable();
    $t->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
    $t->timestamps();
   });
  }
  if(!Schema::hasTable('marks')){
   Schema::create('marks', function(Blueprint $t){
    $t->id(); $t->foreignId('student_id')->constrained()->cascadeOnDelete();
    $t->foreignId('subject_id')->constrained()->cascadeOnDelete();
    $t->string('term'); $t->string('year');
    $t->decimal('cat1',5,2)->default(0); $t->decimal('cat2',5,2)->default(0);
    $t->decimal('exam',5,2)->default(0); $t->decimal('total',5,2)->default(0);
    $t->string('grade')->nullable(); $t->text('teacher_comment')->nullable();
    $t->timestamps();
   });
  }
  if(!Schema::hasTable('attachments')){
   Schema::create('attachments', function(Blueprint $t){
    $t->id(); $t->foreignId('student_id')->constrained()->cascadeOnDelete();
    $t->string('company'); $t->string('supervisor_name')->nullable();
    $t->string('supervisor_phone')->nullable(); $t->string('position')->nullable();
    $t->date('start_date')->nullable(); $t->date('end_date')->nullable();
    $t->enum('status',['pending','approved','ongoing','completed','rejected'])->default('pending');
    $t->text('student_report')->nullable(); $t->text('supervisor_report')->nullable();
    $t->integer('score')->nullable(); $t->timestamps();
   });
  }
  if(!Schema::hasTable('report_cards')){
   Schema::create('report_cards', function(Blueprint $t){
    $t->id(); $t->foreignId('student_id')->constrained()->cascadeOnDelete();
    $t->string('term'); $t->string('year'); $t->decimal('average',5,2)->default(0);
    $t->integer('position')->nullable(); $t->string('overall_grade')->nullable();
    $t->text('headteacher_comment')->nullable(); $t->text('classteacher_comment')->nullable();
    $t->timestamps();
   });
  }
 }
 public function down(): void {}
};
