<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The user must be authenticated (enforced by middleware too)
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'unique:posts,title'],
            'body'  => ['required', 'string', 'min:10'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // slug is NOT accepted — generated automatically
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'A title is required.',
            'title.min'      => 'Title must be at least 3 characters.',
            'title.unique'   => 'This title is already taken.',
            'body.required'  => 'A body/description is required.',
            'body.min'       => 'Body must be at least 10 characters.',
            'image.image'    => 'The file must be an image.',
            'image.mimes'    => 'Only jpg, jpeg, png, webp are allowed.',
            'image.max'      => 'Image must not exceed 2MB.',
        ];
    }
}
