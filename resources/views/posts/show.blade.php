@extends('layout')
@section('content')
<h1 class="h3">{{ $post->title }}</h1>
<p class="text-muted">{{ $post->category->name }} by {{ $post->user->name }} ({{ $post->status }})</p>
<p style="white-space: pre-line">{{ $post->body }}</p>
@can('update', $post)
    <div class="d-flex gap-2 mb-3">
        <a class="btn btn-secondary btn-sm" href="{{ route('posts.edit', $post) }}">Edit</a>
        <form method="post" action="{{ route('posts.destroy', $post) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
    </div>
@endcan
<h2 class="h5 mt-4">Comments</h2>
@foreach ($post->comments as $comment)
    <div class="border-bottom py-2">
        <strong>{{ $comment->user->name }}</strong>: {{ $comment->body }}
        @can('delete', $comment)
            <form method="post" action="{{ route('comments.destroy', $comment) }}">@csrf @method('DELETE')<button class="btn btn-link btn-sm text-danger p-0">Delete comment</button></form>
        @endcan
    </div>
@endforeach
@auth
    <form class="mt-3" method="post" action="{{ route('comments.store', $post) }}">@csrf
        <textarea class="form-control mb-2" name="body" required placeholder="Write a comment"></textarea>
        <button class="btn btn-primary">Post comment</button>
    </form>
@else
    <p class="mt-3"><a href="{{ route('login') }}">Log in</a> to comment.</p>
@endauth
@endsection
