
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_year_numbers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('year');

            $table->unsignedInteger('year_number');

            $table->timestamps();

            // One number per student per year.
            $table->unique(
                ['student_id', 'year'],
                'student_year_numbers_student_year_unique'
            );

            // One student per number in a particular year.
            $table->unique(
                ['year', 'year_number'],
                'student_year_numbers_year_number_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_year_numbers');
    }
};
