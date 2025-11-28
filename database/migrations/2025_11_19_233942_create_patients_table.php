<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('patients', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('email')->unique();
      $table->string('password');
      $table->string('phone')->nullable();
      $table->date('date_of_birth')->nullable();
      $table->enum('gender', ['male', 'female', 'other'])->nullable();
      $table->text('address')->nullable();
      $table->text('medical_history')->nullable();
      $table->string('profile_image')->nullable();
      $table->string('api_token')->unique()->nullable(); // For API authentication
      $table->timestamp('email_verified_at')->nullable();
      $table->rememberToken();
      $table->timestamps();

      // Indexes for frequently queried fields
      $table->index('email');
      $table->index('date_of_birth');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('patients');
  }
};
