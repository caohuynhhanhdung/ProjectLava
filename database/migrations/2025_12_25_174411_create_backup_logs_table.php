<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->timestamp('backup_time')
                ->useCurrent()
                ->useCurrentOnUpdate();
            $table->enum('type', ['auto', 'manual'])->default('manual');
            $table->enum('status', ['success', 'failed'])->default('success');
            $table->string('folder_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');
    }
};
