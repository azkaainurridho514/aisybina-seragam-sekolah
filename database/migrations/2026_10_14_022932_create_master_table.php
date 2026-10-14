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
        Schema::create('master', function (Blueprint $table) {
            $table->string('name');
            $table->string('header_slug');
            $table->string('footer_slug');
            $table->string('description');
            $table->string('image_header')->nullable();
            $table->string('about_us')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('shopee')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('facebook')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master');
    }
};
