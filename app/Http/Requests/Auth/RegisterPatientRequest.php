<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Register Patient Request Validation
 *
 * Validates patient registration input.
 * Required fields: name, email, password
 * Optional fields: phone, date_of_birth, gender, address
 */
class RegisterPatientRequest extends FormRequest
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
      'email' => 'required|email|unique:patients,email',
      'password' => 'required|string|min:8|confirmed',
      'phone' => 'nullable|string|max:20',
      'date_of_birth' => 'nullable|date|before:today',
      'gender' => 'nullable|in:male,female,other',
      'address' => 'nullable|string|max:500',
    ];
  }

  /**
   * Get custom messages for validator errors.
   */
  public function messages(): array
  {
    return [
      'email.unique' => 'This email is already registered as a patient.',
      'password.confirmed' => 'Password confirmation does not match.',
      'date_of_birth.before' => 'Date of birth must be in the past.',
    ];
  }
}
