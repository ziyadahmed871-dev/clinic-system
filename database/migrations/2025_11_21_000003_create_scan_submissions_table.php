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
    Schema::create('scan_submissions', function (Blueprint $table) {
      $table->id();
      $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
      $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('cascade');
      $table->string('file_path');
      $table->string('file_name');
      $table->string('file_type'); // pdf, jpg, png, dicom, etc
      $table->string('scan_type')->nullable(); // CT, MRI, X-ray, etc
      $table->json('ai_analysis_result')->nullable(); // JSON response from HuggingFace
      $table->decimal('ai_confidence', 5, 4)->nullable(); // 0.0000 - 1.0000 confidence score
      $table->enum('status', ['pending', 'analyzed', 'review_required'])->default('pending');
      $table->dateTime('uploaded_date');
      $table->timestamps();

      // Indexes for frequently queried fields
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
    Schema::dropIfExists('scan_submissions');
  }
};
