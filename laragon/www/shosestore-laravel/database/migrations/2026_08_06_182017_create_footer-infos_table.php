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
        Schema::create('footer-infos', function (Blueprint $table) {
            $table->id();
            $table->text('description');
            $table->string('facebook_id_link', 255);
            $table->string('twitter_id_link', 255);
            $table->string('instagram_id_link', 255);
            $table->string('youtube_id_link', 255);
            $table->string('pinterest_id_link', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer-infos');
    }
};
