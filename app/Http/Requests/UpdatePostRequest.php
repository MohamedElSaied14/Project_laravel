<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Post;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route('post');
        if (is_object($postId)) {
            $postId = $postId->id;
        }

        return [
            'title'   => [
                'required', 'string', 'min:3',
                Rule::unique('posts', 'title')->ignore($postId),
            ],
            'body'    => [
                'required',
                'string',
                'min:10',
                // ✅ Check that body is different from the current saved body
                function ($attribute, $value, $fail) use ($postId) {
                    $post = Post::find($postId);
                    if ($post && trim($value) === trim($post->body)) {
                        $fail('You must change the description before updating.');
                    }
                },
            ],
            'user_id' => ['required', 'exists:users,id'],
            'image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'A title is required.',
            'title.min'        => 'Title must be at least 3 characters.',
            'title.unique'     => 'This title is already taken by another post.',
            'body.required'    => 'A description is required.',
            'body.min'         => 'Description must be at least 10 characters.',
            'user_id.required' => 'Please select a creator.',
            'image.image'      => 'The file must be an image.',
            'image.mimes'      => 'Only jpg, jpeg, png, webp are allowed.',
            'image.max'        => 'Image must not exceed 2MB.',
        ];
    }
}