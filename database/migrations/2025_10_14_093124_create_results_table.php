<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('Matriculation_number');
            $table->string('Department');
            $table->string('Course_title');
            $table->string('Course_code');
            $table->integer('Level');
            $table->integer('CA');
            $table->integer('Exam');
            $table->integer('Total');
            $table->string('Grade');
            $table->string('Semester');
            $table->string('Session');
            $table->integer('GPA');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
