<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVisitationRequest extends FormRequest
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
            'description' => 'nullable|string|max:255',
            'logitude' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'place_id' => 'required|exists:places,id',
            'condition_id' => 'required|exists:conditions,id',
            'user_id' => 'required|exists:users,id'
        ];
    }
}
