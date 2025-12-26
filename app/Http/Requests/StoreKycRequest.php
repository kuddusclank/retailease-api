<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\UserRole;

class StoreKycRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization logic will be handled in the controller or a policy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'id_type' => ['required', 'string', 'max:255'],
            'id_number' => ['required', 'string', 'max:255'],
            'id_front' => ['required', 'file', 'mimes:jpg,png', 'max:5120'], // Max 5MB
            'id_back' => ['nullable', 'file', 'mimes:jpg,png', 'max:5120'], // Max 5MB
            'selfie' => ['required', 'file', 'mimes:jpg,png', 'max:5120'], // Max 5MB
            'profile_picture' => ['required', 'file', 'mimes:jpg,png', 'max:5120'], // Max 5MB
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_front.max' => 'The ID front image may not be greater than 5MB.',
            'id_back.max' => 'The ID back image may not be greater than 5MB.',
            'selfie.max' => 'The selfie image may not be greater than 5MB.',
            'profile_picture.max' => 'The profile picture may not be greater than 5MB.',
        ];
    }
}
