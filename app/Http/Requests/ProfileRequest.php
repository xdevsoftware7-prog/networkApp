<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            'name' => 'required',
            'email' => 'required|unique:profiles,email',
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
            'bio' => 'required|min:15',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp'
        ];
    }
}
