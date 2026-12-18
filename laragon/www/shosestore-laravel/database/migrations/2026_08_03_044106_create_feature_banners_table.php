<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_banners', function (Blueprint $table) {
            $table->id();
            $table->string('banner_type')->unique(); // e.g., banner_1, banner_2, banner_3, banner_4
            $table->string('subtitle')->nullable();
            $table->string('title');
            $table->string('discount_text')->nullable();
            $table->string('button_text')->default('SHOP NOW');
            $table->string('button_link')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_banners');
    }
};