<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $reasons = ['Regular Checkup', 'Follow-up', 'Consultation', 'Treatment', 'Diagnosis'];

    return [
      'doctor_id' => Doctor::factory(),
      'patient_id' => Patient::factory(),
      'appointment_date' => fake()->dateTimeBetween('+1 days', '+30 days'),
      'appointment_time' => fake()->time('H:i'),
      'reason' => fake()->randomElement($reasons),
      'status' => 'pending',
      'notes' => fake()->sentence(10),
    ];
  }

  /**
   * Indicate that the appointment is completed.
   */
  public function completed(): static
  {
    return $this->state(fn(array $attributes) => [
      'status' => 'completed',
    ]);
  }

  /**
   * Indicate that the appointment is cancelled.
   */
  public function cancelled(): static
  {
    return $this->state(fn(array $attributes) => [
      'status' => 'cancelled',
    ]);
  }
}
