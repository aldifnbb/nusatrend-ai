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
        Schema::create('business_profiles', function (Blueprint $table) {

            /**
             * Primary Key
             */
            $table->id();

            /**
             * Relasi ke tabel users.
             *
             * Satu user hanya memiliki satu Business Profile.
             */
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            /**
             * Informasi dasar usaha
             */
            $table->string('business_name');

            $table->string('category');

            $table->string('sub_category')
                ->nullable();

            $table->text('description');

            /**
             * Informasi lokasi usaha
             */
            $table->string('province');

            $table->string('city');

            $table->string('district')
                ->nullable();

            $table->text('address');

            /**
             * Informasi bisnis
             */
            $table->string('business_scale');

            $table->string('target_market');

            $table->string('price_range')
                ->nullable();

            $table->year('established_year')
                ->nullable();

            $table->unsignedInteger('employee_count')
                ->nullable();

            /**
             * Media sosial
             */
            $table->string('instagram')
                ->nullable();

            $table->string('tiktok')
                ->nullable();

            $table->string('whatsapp')
                ->nullable();

            $table->string('marketplace')
                ->nullable();

            /**
             * Branding
             */
            $table->string('logo')
                ->nullable();

            $table->string('business_photo')
                ->nullable();

            $table->string('tagline')
                ->nullable();

            /**
             * Timestamp Laravel
             */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
    }
};
