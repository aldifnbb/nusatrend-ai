<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_insights', function (Blueprint $t) {
            $t->id();
            $t->string('keyword', 150);
            $t->string('category', 100);
            $t->string('region', 100);
            $t->string('source', 40);
            $t->unsignedSmallInteger('popularity_score');
            $t->unsignedBigInteger('volume')->nullable();
            $t->date('insight_date')->index();
            $t->timestamps();
            $t->unique(['source', 'region', 'category', 'keyword', 'insight_date'], 'daily_topic');
        });
        Schema::create('opportunities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained('business_profiles')->cascadeOnDelete();
            $t->foreignId('insight_id')->constrained('market_insights');
            $t->unsignedSmallInteger('opportunity_score');
            $t->unsignedSmallInteger('popularity');
            $t->unsignedSmallInteger('fit');
            $t->string('competition');
            $t->string('risk');
            $t->text('reason');
            $t->text('recommendation');
            $t->text('forecast');
            $t->string('engine');
            $t->timestamps();
            $t->index(['business_id', 'id']);
        });
        Schema::create('campaigns', function (Blueprint $t) {
            $t->id();
            $t->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $t->text('caption');
            $t->json('hashtags');
            $t->text('promotion');
            $t->text('poster');
            $t->string('engine');
            $t->timestamps();
        });
        Schema::create('histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $t->string('activity');
            $t->timestamps();
            $t->index(['user_id', 'id']);
        });
        Schema::create('ai_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('task');
            $t->string('model');
            $t->string('status');
            $t->unsignedInteger('duration_ms');
            $t->timestamps();
        });
        Schema::create('followed_topics', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('keyword', 150);
            $t->string('region', 100);
            $t->string('category', 100);
            $t->string('source', 40);
            $t->unique(['user_id', 'source', 'region', 'category', 'keyword'], 'user_topic');
        });
    }

    public function down(): void
    {
        foreach (['followed_topics', 'ai_logs', 'histories', 'campaigns', 'opportunities', 'market_insights'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
