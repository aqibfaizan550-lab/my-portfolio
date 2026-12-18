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
    Schema::create('class_items', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('image')->nullable();
        $table->string('teacher_name')->nullable();
        $table->decimal('price', 8, 2)->default(0);
        $table->string('age_group')->nullable();
        $table->string('time_slot')->nullable();
        $table->integer('capacity')->default(30);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_items');
    }
};
