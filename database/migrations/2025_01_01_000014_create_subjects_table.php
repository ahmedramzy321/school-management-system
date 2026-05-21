<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('credits')->default(1);
            $table->softDeletes();
            $table->timestamps();
            $table->unique(['academic_year_id','code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
