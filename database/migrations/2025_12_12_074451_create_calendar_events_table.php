<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');

            // NGUỒN NGHIỆP VỤ (UI + Google Calendar)
            $table->string('source_type', 20);   // task | todo | project
            $table->unsignedBigInteger('source_id');

            // Thời gian
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();
            $table->dateTime('completed_at')->nullable();

            // Google Calendar
            $table->string('google_event_id')->nullable();
            $table->boolean('is_synced')->default(false);

            // Snapshot hiển thị
            $table->string('title');
            $table->string('status', 20)->default('todo');
            $table->string('priority', 20)->nullable();

            $table->timestamps();

            $table->index('completed_at');
            $table->index(['user_id', 'start_at']);
            $table->index(['user_id', 'status']);

            $table->index(['source_type', 'source_id']);
            $table->index('google_event_id');

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};
