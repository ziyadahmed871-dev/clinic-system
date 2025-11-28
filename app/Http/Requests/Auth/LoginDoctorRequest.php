<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Login Doctor Request Validation
 *
 * Validates doctor login input.
 * Required fields: email, password
 */
class LoginDoctorRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    // Anyone can attempt to login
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
      'email' => 'required|email|exists:doctors,email',
      'password' => 'required|string|min:8',
    ];
  }

  /**
   * Get custom messages for validator errors.
   */
  public function messages(): array
  {
    return [
      'email.exists' => 'No doctor account found with this email.',
      'email.required' => 'Email is required for login.',
      'password.required' => 'Password is required for login.',
    ];
  }
}
