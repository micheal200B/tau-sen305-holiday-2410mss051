<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $r = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'category_id' => [$r, 'exists:categories,id'],
            'title' => [$r, 'string', 'max:200'],
            'body' => [$r, 'string'],
            'status' => [$r, 'in:draft,published'],
        ];
    }
}
