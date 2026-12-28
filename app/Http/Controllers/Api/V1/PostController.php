<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\{CategoryResource, PostResource};
use App\Models\{Category, Post};
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function categories() { return CategoryResource::collection(Category::all()); }

    public function index(Request $request)
    {
        $posts = Post::listed($request->query('category'), $request->query('search'))
            ->with('user', 'category')->paginate(10)->withQueryString();
        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === auth('api')->id(), 404);
        return new PostResource($post->load('user', 'category', 'comments.user'));
    }

    public function store(PostRequest $request)
    {
        $post = $request->user()->posts()->create($request->validated());
        return (new PostResource($post->load('user', 'category')))->response()->setStatusCode(201);
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $post->update($request->validated());
        return new PostResource($post->load('user', 'category'));
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }
}
