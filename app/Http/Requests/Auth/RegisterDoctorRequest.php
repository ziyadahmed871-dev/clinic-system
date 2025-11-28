<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Register Doctor Request Validation
 *
 * Validates doctor registration input.
 * Required fields: name, email, password, specialization, license_number
 * Optional fields: phone, bio
 */
class RegisterDoctorRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    // Anyone can register
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    return [
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:doctors,email',
      'password' => 'required|string|min:8|confirmed',
      'phone' => 'nullable|string|max:20',
      'specialization' => 'required|string|max:100',
      'license_number' => 'required|string|unique:doctors,license_number',
      'bio' => 'nullable|string|max:1000',
    ];
  }

  /**
   * Get custom messages for validator errors.
   */
  public function messages(): array
  {
    return [
      'email.unique' => 'This email is already registered as a doctor.',
      'license_number.unique' => 'This license number is already registered.',
      'password.confirmed' => 'Password confirmation does not match.',
    ];
  }
}
