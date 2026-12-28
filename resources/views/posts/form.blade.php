@extends('layout')
@section('content')
<h1 class="h4">{{ $post->exists ? 'Edit post' : 'New post' }}</h1>
<form method="post" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}">
    @csrf
    @if ($post->exists) @method('PUT') @endif
    <input class="form-control mb-2" name="title" value="{{ old('title', $post->title) }}" placeholder="Title" required>
    <select class="form-select mb-2" name="category_id">
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $post->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <textarea class="form-control mb-2" name="body" rows="8" placeholder="Body" required>{{ old('body', $post->body) }}</textarea>
    <select class="form-select mb-3" name="status">
        @foreach (['draft', 'published'] as $s)<option @selected(old('status', $post->status) === $s)>{{ $s }}</option>@endforeach
    </select>
    <button class="btn btn-primary">Save post</button>
</form>
@endsection
