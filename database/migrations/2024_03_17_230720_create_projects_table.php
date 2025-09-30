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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('uid');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->bigInteger('price_min')->nullable();
            $table->bigInteger('price_max')->nullable();
            $table->foreignId("user_id")->constrained()->casacadeOnDelete();
            $table->foreignId("category_id")->constrained()->casacadeOnDelete();
            $table->text('reject_description')->nullable();
            $table->enum('status',['draft','pending','approved','reject','paid','published','awarded','report']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
