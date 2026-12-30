<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'min:5', 'max:255'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'body' => ['sometimes', 'required', 'string', 'min:20'],
            'status' => ['sometimes', 'required', 'in:draft,published'],
        ];
    }
}