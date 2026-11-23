<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id')->constrained('chat_sessions')->cascadeOnDelete();
            $table->enum('role', ['user', 'aisah'])->comment('Pengirim pesan: user atau aisah');
            $table->text('message');
            $table->string('ai_provider', 100)->nullable()->comment('groq / gemini / template, null jika dari user');
            $table->boolean('context_retrieved')->default(false)->comment('Apakah RAG menemukan konteks');
            $table->integer('response_time_ms')->nullable()->comment('Lama Aisah membalas dalam milidetik');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
