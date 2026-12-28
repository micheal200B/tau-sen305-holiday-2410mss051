<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\{Comment, Post};

class CommentController extends Controller
{
    public function store(CommentRequest $request, Post $post)
    {
        abort_unless($post->status === 'published', 404);
        $post->comments()->create($request->validated() + ['user_id' => $request->user()->id]);
        return back()->with('success', 'Comment posted.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
