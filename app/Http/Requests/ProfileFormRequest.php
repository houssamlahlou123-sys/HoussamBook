<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Profile;

class ProfileFormRequest extends FormRequest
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
            'email' => [
                'required',
                'email',
                Rule::unique(Profile::class)->ignore($this->user()),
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
            'date.date' => 'Please enter a valid date.',
            'date.after' => 'Date must be after January 1, 1900.',
            'date.before_or_equal' => 'You must be at least 18 years old.',
        ];
    }
}
