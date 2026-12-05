<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel profil perusahaan agar seluruh informasi website dapat dikelola admin.
     */
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name', 50)->default('Tivi');
            $table->string('tagline');
            $table->text('description');
            $table->text('vision');
            $table->text('mission');
            $table->text('address');
            $table->string('maps_url', 500)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30);
            $table->string('whatsapp_display', 30);
            $table->string('email');
            $table->string('hours', 120)->nullable();
            $table->string('logo')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('youtube')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
