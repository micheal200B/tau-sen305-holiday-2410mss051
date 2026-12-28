<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\{Category, Post};
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::listed($request->query('category'), $request->query('search'))
            ->with('user', 'category')->paginate(6)->withQueryString();
        return view('posts.index', ['posts' => $posts, 'categories' => Category::all()]);
    }

    public function mine()
    {
        return view('posts.mine', ['posts' => auth()->user()->posts()->latest()->paginate(10)]);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === auth()->id(), 404);
        return view('posts.show', ['post' => $post->load('user', 'category', 'comments.user')]);
    }

    public function create()
    {
        return view('posts.form', ['post' => new Post, 'categories' => Category::all()]);
    }

    public function store(PostRequest $request)
    {
        $post = $request->user()->posts()->create($request->validated());
        return redirect()->route('posts.show', $post)->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.form', ['post' => $post, 'categories' => Category::all()]);
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $post->update($request->validated());
        return redirect()->route('posts.show', $post)->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.mine')->with('success', 'Post deleted.');
    }
}
