<div>
    <h1>{{ $post->title }}</h1>

<p>By {{ $post->user->name }} | {{ $post->published_at->format('Y-m-d') }}</p>

<img src="{{ $post->image }}" width="400">

<div>
    @foreach ($post->categories as $category)
        <a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
    @endforeach
</div>

<div>{!! $post->body !!}</div>

<a href="{{ route('home') }}">Back to Home</a>
 
</div>
