<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->string('student_code')->unique();
            $table->string('national_id')->unique();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male','female','other'])->nullable();
            $table->string('address')->nullable();
            $table->date('enrollment_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['academic_year_id','section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
