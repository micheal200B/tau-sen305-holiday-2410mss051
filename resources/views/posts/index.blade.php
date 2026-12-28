@extends('layout')
@section('content')
<header class="hero my-3">
    <h1 class="display-6 mb-1">Stories from around campus</h1>
    <p class="text-muted mb-0">Read, search and join the conversation.</p>
</header>
<form class="row g-2 my-4">
    <div class="col-sm-6"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search posts"></div>
    <div class="col-8 col-sm-4">
        <select class="form-select" name="category">
            <option value="">All categories</option>
            @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-4 col-sm-2 d-grid"><button class="btn btn-primary">Search</button></div>
</form>
<div class="row g-3 mb-4">
    @forelse ($posts as $post)
        <div class="col-md-6">
            <article class="post h-100 p-3">
                <span class="tag">{{ $post->category->name }}</span>
                <h2 class="h5 mt-2"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                <p>{{ Str::limit($post->body, 130) }}</p>
                <p class="text-muted small mb-0">{{ $post->user->name }}, {{ $post->published_at->format('d M Y') }}</p>
            </article>
        </div>
    @empty
        <p>No posts found. Try another search or category.</p>
    @endforelse
</div>
{{ $posts->links() }}
@endsection
