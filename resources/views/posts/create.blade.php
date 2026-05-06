<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-4">Create Post</h1>

    {{-- enctype required for file upload --}}
    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Title --}}
        <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
        <input class="w-full border p-2 mb-1 rounded @error('title') border-red-500 @enderror"
               placeholder="Title" name="title" value="{{ old('title') }}">
        @error('title')
            <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
        @enderror

        {{-- Body --}}
        <label class="block text-sm font-medium text-gray-700 mt-3 mb-1">Description *</label>
        <textarea class="w-full border p-2 mb-1 rounded @error('body') border-red-500 @enderror"
                  placeholder="Body" name="body" rows="4">{{ old('body') }}</textarea>
        @error('body')
            <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
        @enderror

        {{-- Creator dropdown --}}
        <label class="block text-sm font-medium text-gray-700 mt-3 mb-1">Creator *</label>
        <select name="user_id"
                class="w-full border p-2 mb-1 rounded @error('user_id') border-red-500 @enderror">
            <option value="">-- Select Creator --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
        @enderror

        {{-- Image upload --}}
        <label class="block text-sm font-medium text-gray-700 mt-3 mb-1">Image (optional)</label>
        <input type="file" name="image" accept="image/*"
               class="w-full border p-2 rounded @error('image') border-red-500 @enderror">
        <p class="text-xs text-gray-400 mt-1">jpg, jpeg, png, webp — max 2MB</p>
        @error('image')
            <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
        @enderror

        <button class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded mt-4">
            Save Post
        </button>
    </form>

</div>
</body>
</html>