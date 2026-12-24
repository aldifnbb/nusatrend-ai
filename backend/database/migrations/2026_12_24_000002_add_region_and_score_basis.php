<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_profiles', function (Blueprint $table) {
            $table->string('area_code', 13)->nullable();
            $table->string('village', 100)->nullable();
        });
        Schema::table('market_insights', function (Blueprint $table) {
            $table->unsignedBigInteger('reference_volume')->nullable();
            $table->unsignedSmallInteger('sample_size')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('market_insights', fn (Blueprint $table) => $table->dropColumn(['reference_volume', 'sample_size']));
        Schema::table('business_profiles', fn (Blueprint $table) => $table->dropColumn(['area_code', 'village']));
    }
};
