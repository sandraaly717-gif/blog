<div>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="max-w-6xl mx-auto px-4 py-8">

    <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">My Blog</a>

    <h1 class="text-2xl font-bold my-6">Category: {{ $category->name }}</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($posts as $post)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <img src="{{ $post->image }}" class="w-full h-44 object-cover">
                <div class="p-4">
                    <div class="flex flex-wrap gap-1 mb-2">
                        @foreach ($post->categories as $cat)
                            <a href="{{ route('categories.show', $cat) }}"
                               class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                    <h2 class="text-lg font-semibold mb-2">
                        <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                    </h2>
                    <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($post->excerpt, 100) }}</p>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No posts in this category yet.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $posts->links() }}</div>

</div>
</body>
</html>
</div>
