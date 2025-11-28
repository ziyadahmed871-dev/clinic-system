<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    return [
      'name' => fake()->name(),
      'email' => fake()->unique()->safeEmail(),
      'password' => Hash::make('password'),
      'phone' => fake()->phoneNumber(),
      'date_of_birth' => fake()->dateTimeBetween('-80 years', '-18 years'),
      'gender' => fake()->randomElement(['male', 'female', 'other']),
      'address' => fake()->address(),
      'medical_history' => fake()->sentence(10),
      'profile_image' => null,
      'api_token' => Str::random(80),
      'email_verified_at' => now(),
      'remember_token' => Str::random(10),
    ];
  }

  /**
   * Indicate that the patient's email should be unverified.
   */
  public function unverified(): static
  {
    return $this->state(fn(array $attributes) => [
      'email_verified_at' => null,
    ]);
  }
}
