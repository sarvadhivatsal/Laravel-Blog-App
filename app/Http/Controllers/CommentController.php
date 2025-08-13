<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $blogid)
    {
        $request->validate([
            'email'   => 'required|email|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'blog_id' => $blogid, 
            'email'   => $request->email,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}
