<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rules\Password;

class SignupFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|min:3',
            'email' => 'required|email|unique:profiles,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
            'date' => 'nullable|date|after:1900-01-01|before_or_equal:-18 years',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Full Name is required.',
            'name.string' => 'Full Name must be a string.',
            'name.max' => 'Full Name cannot exceed 255 characters.',
            'name.min' => 'Full Name must be at least 3 characters long.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'date.date' => 'Please enter a valid date.',
            'date.after' => 'Date must be after January 1, 1900.',
            'date.before_or_equal' => 'You must be at least 18 years old.',
            'password.letters' => 'Password must contain at least one letter.',
            'password.mixedCase' => 'Password must contain both uppercase and lowercase letters.',
            'password.numbers' => 'Password must contain at least one number.',
            'password.symbols' => 'Password must contain at least one symbol.',
        ];
    }
}
