<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('entity');
            $table->enum('direction', ['mysql_to_sqlsrv','sqlsrv_to_mysql'])->default('sqlsrv_to_mysql');
            $table->unsignedInteger('records_processed')->default(0);
            $table->enum('status', ['running','success','failed'])->default('running');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
        Schema::create('failed_syncs', function (Blueprint $table) {
            $table->id();
            $table->string('entity');
            $table->json('payload')->nullable();
            $table->text('error')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamps();
        });
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->string('level')->default('info');
            $table->string('channel')->default('app');
            $table->text('message');
            $table->json('context')->nullable();
            $table->timestamps();
            $table->index(['level','channel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_logs');
        Schema::dropIfExists('failed_syncs');
        Schema::dropIfExists('sync_logs');
    }
};
