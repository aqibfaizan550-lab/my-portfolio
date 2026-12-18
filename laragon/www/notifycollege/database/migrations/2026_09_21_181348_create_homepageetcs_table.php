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
        Schema::create('homepageetcs', function (Blueprint $table) {
            $table->id();
            $table->string('homepage_title');
            $table->string('homepage_subtitle');
            $table->text('tech_description');
            $table->string('total_courses');
            $table->string('total_review');
            $table->string('total_student');
            $table->text('video_description');
            $table->string('video_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepageetcs');
    }
};
