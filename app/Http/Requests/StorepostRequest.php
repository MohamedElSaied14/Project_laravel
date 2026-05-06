<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'   => ['required', 'string', 'min:3', 'unique:posts,title'],
            'body'    => ['required', 'string', 'min:10'],
            'user_id' => ['required', 'exists:users,id'],
            // image is optional — mimes validates format — max 2MB
            'image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'A title is required.',
            'title.min'        => 'Title must be at least 3 characters.',
            'title.unique'     => 'This title is already taken.',
            'body.required'    => 'A description is required.',
            'body.min'         => 'Description must be at least 10 characters.',
            'user_id.required' => 'Please select a creator.',
            'image.image'      => 'The file must be an image.',
            'image.mimes'      => 'Only jpg, jpeg, png, webp are allowed.',
            'image.max'        => 'Image must not exceed 2MB.',
        ];
    }
}