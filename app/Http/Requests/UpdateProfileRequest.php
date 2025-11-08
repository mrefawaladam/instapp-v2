<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar_url' => ['nullable', 'url', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
            'display_name' => ['nullable', 'string', 'max:100'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash'],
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
            'bio.max' => 'Bio cannot exceed 500 characters.',
            'avatar_url.url' => 'Avatar URL must be a valid URL.',
            'avatar_url.max' => 'Avatar URL cannot exceed 255 characters.',
            'avatar.image' => 'Avatar must be an image file.',
            'avatar.mimes' => 'Avatar must be a JPEG, JPG, PNG, or GIF file.',
            'avatar.max' => 'Avatar file size cannot exceed 2MB.',
            'display_name.max' => 'Display name cannot exceed 100 characters.',
            'username.max' => 'Username cannot exceed 50 characters.',
            'username.alpha_dash' => 'Username can only contain letters, numbers, dashes, and underscores.',
        ];
    }
}

