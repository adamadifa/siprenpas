<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->unique()->comment('UUID unik per pengunjung, disimpan di localStorage browser');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('page_origin', 255)->nullable()->comment('Halaman dari mana chat dimulai');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('last_active_at')->useCurrent();
            $table->integer('message_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_sessions');
    }
};
