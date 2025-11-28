<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $specializations = ['Cardiology', 'Neurology', 'Orthopedics', 'Dermatology', 'Pediatrics', 'General Practice'];

    return [
      'name' => fake()->name('male'),
      'email' => fake()->unique()->safeEmail(),
      'password' => Hash::make('password'),
      'phone' => fake()->phoneNumber(),
      'specialization' => fake()->randomElement($specializations),
      'license_number' => 'LIC-' . strtoupper(Str::random(10)),
      'bio' => fake()->sentence(15),
      'profile_image' => null,
      'api_token' => Str::random(80),
      'email_verified_at' => now(),
      'remember_token' => Str::random(10),
    ];
  }

  /**
   * Indicate that the doctor's email should be unverified.
   */
  public function unverified(): static
  {
    return $this->state(fn(array $attributes) => [
      'email_verified_at' => null,
    ]);
  }
}
