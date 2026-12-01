<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ImageRequest extends FormRequest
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
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'picture.required' => 'Please select an image to upload.',
            'picture.image' => 'The selected file must be an image.',
            'picture.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'picture.max' => 'The image size must not exceed 2MB.',
        ];
    }
}
