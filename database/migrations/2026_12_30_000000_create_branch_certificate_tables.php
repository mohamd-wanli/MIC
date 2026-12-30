<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_sync', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedBigInteger('revision')->default(0);
            $table->timestamp('updated_at')->nullable();
        });
        // Year zero serializes page assignments and certificate limits across both buildings.
        DB::table('certificate_sync')->insert(['year' => 0]);

        Schema::create('branch_students', function (Blueprint $table) {
            $table->foreignId('annual_import_id')->primary()->constrained('annual_imports')->restrictOnDelete();
            foreach (['firstname', 'fathername', 'lastname', 'national_number', 'mothername',
                'date_of_birth', 'nationality', 'mobile'] as $field) {
                $table->string($field)->nullable();
            }
            $table->date('birth_date')->nullable();
        });
        Schema::create('branch_courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('source_id');
            $table->unique(['year', 'source_id']);
            $table->integer('page_number')->nullable()->unique();
            foreach (['coursenumber', 'course_name', 'department_name', 'teacher_name', 'days_of_course'] as $field) {
                $table->string($field, 512)->nullable();
            }
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->time('start_hour')->nullable();
            $table->time('end_hour')->nullable();
        });
        Schema::create('branch_enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('source_id')->unique();
            $table->foreignId('annual_import_id')->constrained('branch_students', 'annual_import_id')->restrictOnDelete();
            $table->foreignId('branch_course_id')->constrained('branch_courses')->restrictOnDelete();
            $table->string('serial_number')->nullable();
            $table->string('coursegrade')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('certificate_number')->nullable()->index();
            $table->integer('group_number')->nullable()->index();
            $table->integer('input_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_enrollments');
        Schema::dropIfExists('branch_courses');
        Schema::dropIfExists('branch_students');
        Schema::dropIfExists('certificate_sync');
    }
};
