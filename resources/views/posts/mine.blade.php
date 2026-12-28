@extends('layout')
@section('content')
<h1 class="h4">My posts</h1>
<ul class="list-group mb-3">
    @forelse ($posts as $post)
        <li class="list-group-item d-flex justify-content-between">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a><span>{{ $post->status }}</span>
        </li>
    @empty
        <li class="list-group-item">You have no posts yet.</li>
    @endforelse
</ul>
{{ $posts->links() }}
@endsection
