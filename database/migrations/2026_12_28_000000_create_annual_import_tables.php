<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_import_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->index();
            $table->unsignedBigInteger('user_id');
            $table->char('file_hash', 64);
            $table->unsignedInteger('total');
            $table->unsignedInteger('added');
            $table->unsignedInteger('renamed');
            $table->timestamps();
        });

        Schema::create('annual_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('annual_import_batches');
            $table->char('branch', 1);
            $table->unsignedBigInteger('source_id');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('year_number');
            $table->string('fullname', 800);
            $table->unique(['year', 'branch', 'source_id']);
            $table->unique(['year', 'year_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_imports');
        Schema::dropIfExists('annual_import_batches');
    }
};
