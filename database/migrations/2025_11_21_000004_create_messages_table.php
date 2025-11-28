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
    Schema::create('messages', function (Blueprint $table) {
      $table->id();
      $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');

      // Polymorphic relationship fields for sender (Doctor or Patient)
      $table->morphs('sender'); // Creates sender_type and sender_id columns

      $table->text('message');
      $table->boolean('is_read')->default(false);
      $table->timestamp('read_at')->nullable();
      $table->timestamps();

      // Indexes for frequently queried fields
      $table->index('appointment_id');
      // Note: morphs() automatically creates index on sender_type and sender_id
      $table->index('is_read');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('messages');
  }
};
