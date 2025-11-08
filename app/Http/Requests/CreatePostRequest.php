<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CreatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'caption' => ['nullable', 'string', 'max:2200'],
            'visibility' => ['required', 'string', 'in:public,followers,private'],
            'location' => ['nullable', 'string', 'max:255'],
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'], // 5MB per image
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'caption.max' => 'Caption cannot exceed 2200 characters.',
            'visibility.required' => 'Visibility is required.',
            'visibility.in' => 'Visibility must be public, followers, or private.',
            'location.max' => 'Location cannot exceed 255 characters.',
            'images.required' => 'At least one image is required.',
            'images.array' => 'Images must be an array.',
            'images.min' => 'At least one image is required.',
            'images.max' => 'Maximum 10 images allowed per post.',
            'images.*.image' => 'Each file must be an image.',
            'images.*.mimes' => 'Each image must be a JPEG, JPG, PNG, or GIF file.',
            'images.*.max' => 'Each image cannot exceed 5MB.',
        ];
    }
}

