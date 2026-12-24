<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_turns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opportunity_id')->nullable()->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->text('answer');
            $table->string('engine', 30);
            $table->timestamp('created_at');
            $table->index(['user_id', 'opportunity_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_turns');
    }
};
