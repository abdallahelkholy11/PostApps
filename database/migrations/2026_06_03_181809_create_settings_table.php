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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('sitename')->nullable()->default('DIVIO');
            $table->string('facebook')->nullable()->default('https://www.facebook.com/');
            $table->string('youtube')->nullable()->default('https://www.youtube.com/');
            $table->string('linkedin')->nullable()->default('https://www.linkedin.com/');
            $table->string('instagram')->nullable()->default('https://www.instagram.com/');
            $table->text('about_us')->nullable()->default('Lorem ipsum dolor sit amet, consectetur adipisicing elit. Saepe nostrum ullam eveniet pariatur voluptates odit, fuga atque ea nobis sit soluta odio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
