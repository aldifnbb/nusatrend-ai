<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ai_analyses', function (Blueprint $table) {

            $table->id();

            /**
             * Relasi ke Business Profile.
             *
             * Satu Business Profile
             * memiliki satu AI Analysis.
             */
            $table->foreignId('business_profile_id')
                ->constrained()
                ->cascadeOnDelete()
                ->unique();

            /**
             * Skor digitalisasi usaha.
             */
            $table->unsignedTinyInteger('digital_score');

            /**
             * Seluruh hasil analisis AI.
             *
             * Disimpan dalam format JSON
             * agar fleksibel jika struktur
             * analisis berkembang.
             */
            $table->json('analysis_result');

            /**
             * Versi prompt/model AI.
             *
             * Contoh:
             * prompt-v1
             * gpt-5.5
             * gemini-2.5
             */
            $table->string('analysis_version', 100);

            /**
             * Waktu analisis dilakukan.
             */
            $table->timestamp('analyzed_at');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_analyses');
    }
};
