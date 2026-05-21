<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->dateTime('exam_date');
            $table->unsignedInteger('total_marks')->default(100);
            $table->unsignedInteger('pass_marks')->default(50);
            $table->enum('type', ['quiz','midterm','final','assignment'])->default('quiz');
            $table->softDeletes();
            $table->timestamps();
            $table->index(['subject_id','exam_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
