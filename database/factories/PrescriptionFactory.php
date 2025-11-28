<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Prescription>
 */
class PrescriptionFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $medications = [
      ['name' => 'Aspirin', 'strength' => '500mg'],
      ['name' => 'Ibuprofen', 'strength' => '400mg'],
      ['name' => 'Paracetamol', 'strength' => '650mg'],
      ['name' => 'Amoxicillin', 'strength' => '250mg'],
      ['name' => 'Metformin', 'strength' => '1000mg'],
    ];

    return [
      'doctor_id' => Doctor::factory(),
      'patient_id' => Patient::factory(),
      'appointment_id' => Appointment::factory(),
      'medications' => fake()->randomElements($medications, 2),
      'dosage' => fake()->randomElement(['1 tablet', '2 tablets', '1 capsule', '1 injection']),
      'frequency' => fake()->randomElement(['Once daily', 'Twice daily', 'Three times daily', 'As needed']),
      'duration' => fake()->randomElement(['5 days', '10 days', '1 week', '2 weeks', '1 month']),
      'instructions' => fake()->sentence(10),
      'status' => 'active',
      'prescribed_date' => now(),
    ];
  }

  /**
   * Indicate that the prescription is completed.
   */
  public function completed(): static
  {
    return $this->state(fn(array $attributes) => [
      'status' => 'completed',
    ]);
  }
}
