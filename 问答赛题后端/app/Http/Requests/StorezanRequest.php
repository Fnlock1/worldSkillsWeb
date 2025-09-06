<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorezanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            "type" => "required|in:1,2",
            "objId" => "required|exists:tiezis,id",
            "zan" => "required|in:1,-1",
        ];
    }
}
