<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScanSubmission>
 */
class ScanSubmissionFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $scanTypes = ['CT', 'MRI', 'X-ray', 'Ultrasound', 'PET'];
    $fileTypes = ['pdf', 'jpg', 'png', 'dicom'];

    return [
      'patient_id' => Patient::factory(),
      'appointment_id' => Appointment::factory(),
      'file_path' => 'scans/' . fake()->uuid() . '.' . fake()->randomElement($fileTypes),
      'file_name' => fake()->fileName(),
      'file_type' => fake()->randomElement($fileTypes),
      'scan_type' => fake()->randomElement($scanTypes),
      'ai_analysis_result' => null, // Will be populated after HuggingFace analysis
      'ai_confidence' => null,
      'status' => 'pending',
      'uploaded_date' => now(),
    ];
  }

  /**
   * Indicate that the scan has been analyzed.
   */
  public function analyzed(): static
  {
    return $this->state(fn(array $attributes) => [
      'status' => 'analyzed',
      'ai_analysis_result' => [
        'predictions' => [
          ['class' => 'normal', 'confidence' => 0.92],
        ],
        'raw_output' => 'Analysis completed',
      ],
      'ai_confidence' => 0.92,
    ]);
  }

  /**
   * Indicate that the scan requires review.
   */
  public function reviewRequired(): static
  {
    return $this->state(fn(array $attributes) => [
      'status' => 'review_required',
      'ai_analysis_result' => [
        'predictions' => [
          ['class' => 'abnormal', 'confidence' => 0.75],
        ],
        'raw_output' => 'Potential issues detected - doctor review required',
      ],
      'ai_confidence' => 0.75,
    ]);
  }
}
