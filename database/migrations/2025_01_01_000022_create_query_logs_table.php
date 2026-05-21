<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('query_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('connection')->default('mysql');
            $table->text('query');
            $table->unsignedInteger('execution_time_ms')->default(0);
            $table->unsignedInteger('rows_returned')->default(0);
            $table->enum('status', ['success','failed'])->default('success');
            $table->text('error')->nullable();
            $table->timestamps();
            $table->index(['user_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('query_logs');
    }
};
