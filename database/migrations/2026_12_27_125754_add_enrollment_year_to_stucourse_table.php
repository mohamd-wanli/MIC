
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stucourse', function (Blueprint $table) {
            $table->unsignedSmallInteger('enrollment_year')->nullable();

            $table->index(
                ['student_id', 'enrollment_year'],
                'stucourse_student_enrollment_year_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('stucourse', function (Blueprint $table) {
            $table->dropIndex(
                'stucourse_student_enrollment_year_idx'
            );

            $table->dropColumn('enrollment_year');
        });
    }
};
