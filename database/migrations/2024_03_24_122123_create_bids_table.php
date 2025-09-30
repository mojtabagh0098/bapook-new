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
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->text('description')->nullable();
            $table->bigInteger('price')->nullable();
            $table->integer('deadline')->nullable();
            $table->string('report')->nullable();
            $table->enum('status',['draft','sent','approved','reported']);
            $table->foreignId("project_id")->constrained()->casacadeOnDelete();
            $table->foreignId("user_id")->constrained()->casacadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
