<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('error_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('category');
            $table->text('description')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->enum('level', ['Thấp', 'Trung bình', 'Cao', 'Nghiêm trọng'])
                ->default('Cao');
            $table->enum('status', ['Mới', 'Đang xử lý', 'Đã giải quyết'])
                ->default('Mới');
            $table->timestamps();

            $table->index(['status', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('error_reports');
    }
};
