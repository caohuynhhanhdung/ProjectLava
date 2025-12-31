<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statistics_logs_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');

            $table->date('log_date');

            // Tổng
            $table->integer('total_events')->default(0);
            $table->integer('completed_events')->default(0);
            $table->integer('pending_events')->default(0);
            $table->integer('overdue_events')->default(0);

            // Theo source_type
            $table->integer('total_project_events')->default(0);
            $table->integer('completed_project_events')->default(0);

            $table->integer('total_task_events')->default(0);
            $table->integer('completed_task_events')->default(0);

            $table->integer('total_todo_events')->default(0);
            $table->integer('completed_todo_events')->default(0);

            $table->timestamps();

            // 1 snapshot / user / day
            $table->unique(['user_id', 'log_date']);

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistics_logs_user');
    }
};
