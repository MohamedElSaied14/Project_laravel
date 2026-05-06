<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * GET api/posts — paginated list of all posts with creator info.
     */
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);
        return PostResource::collection($posts);
    }

    /**
     * GET api/posts/{id} — single post with creator info.
     */
    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return new PostResource($post);
    }

    /**
     * POST api/posts — store a new post.
     * - slug is auto-generated from title via Sluggable (not user-supplied)
     * - user_id is taken from the authenticated Sanctum token
     */
    public function store(StorePostRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create([
            'title'   => $request->title,
            'body'    => $request->body,
            'user_id' => $request->user()->id,
            'image'   => $imagePath,
        ]);

        return response()->json([
            'message' => 'Post created successfully.',
            'post'    => new PostResource($post->load('user')),
        ], 201);
    }
}
