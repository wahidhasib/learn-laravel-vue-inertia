<?php

namespace App\Http\Controllers;

use App\Models\PostComment;
use Illuminate\Http\Request;

class PostCommentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'comment' => 'required|string',
            'post_id' => 'required|numeric|exists:posts,id',
        ]);

        PostComment::create($validated);

        return back()->with('success', 'Your comment was added!');
    }
}
