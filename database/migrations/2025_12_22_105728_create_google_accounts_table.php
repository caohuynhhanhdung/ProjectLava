<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('google_accounts', function (Blueprint $table) {
            $table->id();

            // Liên kết user
            $table->unsignedBigInteger('user_id');

            // Google identity (để debug + hiển thị)
            $table->string('google_email')->nullable();
            $table->string('google_id')->nullable();

            // OAuth tokens
            $table->text('access_token');
            $table->text('refresh_token')->nullable();

            // Token expiration
            $table->timestamp('token_expires_at')->nullable();

            // Trạng thái liên kết
            $table->boolean('is_connected')->default(true);
            $table->timestamp('connected_at')->nullable();
            $table->timestamp('disconnected_at')->nullable();

            $table->timestamps();

            $table->unique('user_id');

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('google_accounts');
    }
};
