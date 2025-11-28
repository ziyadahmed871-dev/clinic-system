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
    Schema::create('prescriptions', function (Blueprint $table) {
      $table->id();
      $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
      $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
      $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
      $table->json('medications')->nullable(); // JSON array of medication objects
      $table->string('dosage')->nullable();
      $table->string('frequency')->nullable();
      $table->string('duration')->nullable();
      $table->text('instructions')->nullable();
      $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
      $table->dateTime('prescribed_date');
      $table->timestamps();

      // Indexes for frequently queried fields
      $table->index('doctor_id');
      $table->index('patient_id');
      $table->index('appointment_id');
      $table->index('status');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('prescriptions');
  }
};
