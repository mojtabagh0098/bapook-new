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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            // Telegram User ID
            $table->string('uid')->unique();
            // Telegram Chat ID
            $table->string('chat_id')->unique();
            // User Role in Bot ['freelancer','employer','admin']
            $table->enum('role',['admin','freelancer','employer','none']);
            $table->string('phone')->nullable();
            $table->integer('balance')->default(0);
            $table->enum('status',['active','block']);
            $table->text('report')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('step')->default('start');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
