<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts        = Post::with('user')->latest()->paginate(10);
        $trashedPosts = Post::onlyTrashed()->latest()->get();
        return view('posts.index', compact('posts', 'trashedPosts'));
    }

    public function create()
    {
        $users = User::all();
        return view('posts.create', compact('users'));
    }

    public function store(StorePostRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            // Store in storage/app/public/posts/
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'title'   => $request->title,
            'body'    => $request->body,
            'user_id' => $request->user_id,
            'image'   => $imagePath,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function show(string $id)
    {
        $post = Post::with('user')->findOrFail($id);
        return view('posts.view', compact('post'));
    }

    public function edit(string $id)
    {
        $post  = Post::findOrFail($id);
        $users = User::all();
        return view('posts.edit', compact('post', 'users'));
    }

    public function update(UpdatePostRequest $request, string $post)
    {
        $postModel = Post::findOrFail($post);

        $imagePath = $postModel->image; // keep existing image by default

        if ($request->hasFile('image')) {
            // Delete old image
            if ($postModel->image) {
                Storage::disk('public')->delete($postModel->image);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $postModel->update([
            'title'   => $request->title,
            'body'    => $request->body,
            'user_id' => $request->user_id,
            'image'   => $imagePath,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        // Delete image from storage before soft-deleting
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
            $post->image = null;
            $post->save();
        }

        $post->delete(); // soft delete
        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }

    public function restore(string $id)
    {
        Post::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('posts.index')->with('success', 'Post restored.');
    }
}