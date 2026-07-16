<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_retries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained()->cascadeOnDelete();
            $table->integer('attempt');
            $table->timestamp('retry_after');
            $table->string('status')->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('scheduled_at');
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
            $table->index(['notification_id', 'attempt']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_retries');
    }
};
