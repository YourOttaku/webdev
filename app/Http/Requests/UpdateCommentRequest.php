<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    # при оновленні змінюється лише текст коментаря
    public function rules(): array
    {
        return [
            'content' => ['sometimes', 'required', 'string'],
        ];
    }
}
