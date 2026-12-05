<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="max-w-3xl mx-auto px-4 py-8">

    <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">My Blog</a>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden mt-6">
        <img src="{{ $post->image }}" class="w-full h-72 object-cover">

        <div class="p-6">
            <div class="flex flex-wrap gap-2 mb-3">
                @foreach ($post->categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                       class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <h1 class="text-3xl font-bold mb-2">{{ $post->title }}</h1>
            <p class="text-sm text-gray-400 mb-6">
                By {{ $post->user->name }} | {{ $post->published_at->format('Y-m-d') }}
            </p>

            <div class="leading-8 space-y-4">{!! $post->body !!}</div>
        </div>
    </div>

    <a href="{{ route('home') }}" class="text-indigo-600 mt-6 inline-block">&larr; Back to Home</a>

</div>
</body>
</html>