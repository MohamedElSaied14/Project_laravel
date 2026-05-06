<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-10">
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">

    <a href="{{ route('posts.index') }}"
       class="text-blue-500 hover:underline text-sm mb-4 inline-block">← Back to Posts</a>

    @if($post)
        {{-- Post image --}}
        @if($post->image)
            <img src="{{ Storage::url($post->image) }}"
                 alt="{{ $post->title }}"
                 class="w-full h-64 object-cover rounded-xl mb-6 shadow">
        @endif

        <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $post->title }}</h1>

        <div class="flex items-center gap-4 text-sm text-gray-500 mb-6">
            <span>
                <i class="bi bi-person-circle text-blue-400"></i>
                {{ $post->user->name ?? 'Unknown' }}
            </span>
            <span>
                <i class="bi bi-clock"></i>
                {{-- Carbon: isoFormat for full readable date --}}
                {{ $post->created_at->isoFormat('dddd, MMMM D, YYYY [at] h:mm A') }}
            </span>
            <span class="text-gray-400 italic">{{ $post->created_at->diffForHumans() }}</span>
        </div>

        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $post->body }}</p>

        <div class="mt-8 flex gap-3">
            <a href="{{ route('posts.edit', $post->id) }}"
               class="bg-yellow-400 hover:bg-yellow-500 text-white px-5 py-2 rounded-lg">Edit</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                  onsubmit="return confirm('Delete this post?')">
                @csrf @method('DELETE')
                <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg">Delete</button>
            </form>
        </div>
    @else
        <p class="text-gray-500">Post not found.</p>
    @endif

</div>
</body>
</html>