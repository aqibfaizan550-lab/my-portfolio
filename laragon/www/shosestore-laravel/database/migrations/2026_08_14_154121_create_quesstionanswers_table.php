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
        Schema::create('quesstionanswers', function (Blueprint $table) {
            $table->id();
            $table->string('cname', 255);
            $table->string('cemail', 255);
            $table->string('cphone', 255);
            $table->string('csubject', 255);
            $table->text('cmessage');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quesstionanswers');
    }
};
