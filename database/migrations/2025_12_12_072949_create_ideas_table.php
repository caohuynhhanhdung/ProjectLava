<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ideas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');

            $table->string('title', 255);
            $table->text('content')->nullable();
            $table->string('image', 255)->nullable();

            $table->enum('status', [
                'draft',
                'linked',
                'converted'
            ])->default('draft');

            // Liên kết nhẹ (mở rộng – không bắt buộc)
            $table->string('linked_type')->nullable();
            $table->unsignedBigInteger('linked_id')->nullable();

            // Kết quả chuyển đổi
            $table->string('converted_type')->nullable();
            $table->unsignedBigInteger('converted_id')->nullable();

            $table->index(['status']);
            $table->index(['converted_type', 'converted_id']);

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ideas');
    }
};
