<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $senderType = fake()->randomElement(['doctor', 'patient']);

    if ($senderType === 'doctor') {
      $senderId = Doctor::factory()->create()->id;
    } else {
      $senderId = Patient::factory()->create()->id;
    }

    return [
      'appointment_id' => Appointment::factory(),
      'sender_id' => $senderId,
      'sender_type' => $senderType,
      'message' => fake()->sentence(15),
      'is_read' => false,
      'read_at' => null,
    ];
  }

  /**
   * Indicate that the message has been read.
   */
  public function read(): static
  {
    return $this->state(fn(array $attributes) => [
      'is_read' => true,
      'read_at' => now(),
    ]);
  }

  /**
   * Set sender as a Doctor.
   */
  public function fromDoctor(Doctor $doctor = null): static
  {
    return $this->state(fn(array $attributes) => [
      'sender_id' => $doctor?->id ?? Doctor::factory()->create()->id,
      'sender_type' => 'doctor',
    ]);
  }

  /**
   * Set sender as a Patient.
   */
  public function fromPatient(Patient $patient = null): static
  {
    return $this->state(fn(array $attributes) => [
      'sender_id' => $patient?->id ?? Patient::factory()->create()->id,
      'sender_type' => 'patient',
    ]);
  }
}
