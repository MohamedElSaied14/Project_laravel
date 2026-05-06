<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen p-10">
<div class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">📌 Posts</h1>
        <a href="{{ route('posts.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition">
            + New Post
        </a>
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Posts table --}}
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden mb-10">
        <table class="w-full text-left">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Image</th>
                    <th class="p-4">Title</th>
                    <th class="p-4">Slug</th>
                    <th class="p-4">Creator</th>       {{-- ✅ user name --}}
                    <th class="p-4">Created At</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($posts as $post)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-4 text-gray-500 font-semibold">{{ $post->id }}</td>

                    {{-- Image thumbnail --}}
                    <td class="p-4">
                        @if($post->image)
                            <img src="{{ Storage::url($post->image) }}"
                                 alt="post image"
                                 class="w-14 h-14 object-cover rounded-lg shadow">
                        @else
                            <span class="text-gray-400 text-sm">No image</span>
                        @endif
                    </td>

                    <td class="p-4 font-medium text-gray-800">{{ $post->title }}</td>

                    {{-- ✅ Slug column --}}
                    <td class="p-4 text-sm text-indigo-600 font-mono">{{ $post->slug ?? '—' }}</td>

                    {{-- ✅ User name from relationship --}}
                    <td class="p-4 text-gray-600">
                        <i class="bi bi-person-circle text-blue-400"></i>
                        {{ $post->user->name ?? 'N/A' }}
                    </td>

                    {{-- Carbon formatted date --}}
                    <td class="p-4 text-gray-500 text-sm">
                        <i class="bi bi-clock"></i>
                        {{ $post->created_at->format('d M Y, h:i A') }}<br>
                        <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                    </td>

                    <td class="p-4">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('posts.show', $post->id) }}"
                               class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-200 text-sm">View</a>
                            <a href="{{ route('posts.edit', $post->id) }}"
                               class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-lg hover:bg-yellow-200 text-sm">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this post?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-600 px-3 py-1 rounded-lg hover:bg-red-200 text-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center p-10 text-gray-400 text-lg">No posts found 😢</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center mb-10">
        {{ $posts->links() }}
    </div>

    {{-- Trashed posts --}}
    @if($trashedPosts->isNotEmpty())
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="bg-red-600 text-white px-6 py-3 font-semibold text-lg">
            🗑 Deleted Posts
        </div>
        <table class="w-full text-left">
            <thead class="bg-red-50 text-red-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Title</th>
                    <th class="p-4">Deleted At</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($trashedPosts as $post)
                <tr class="border-b hover:bg-red-50 transition">
                    <td class="p-4 text-gray-500">{{ $post->id }}</td>
                    <td class="p-4 text-gray-700">{{ $post->title }}</td>
                    <td class="p-4 text-sm text-gray-500">
                        {{ $post->deleted_at->format('d M Y, h:i A') }}
                    </td>
                    <td class="p-4 text-center">
                        <form action="{{ route('posts.restore', $post->id) }}" method="POST" class="inline">
                            @csrf
                            <button class="bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200 text-sm">
                                ↩ Restore
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif

</div>
</body>
</html>