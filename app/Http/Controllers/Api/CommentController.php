<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request) {
        $comment = Comment::create([
            'content' => $request->content, // <-- pakai content!
            'user_id' => auth()->id(),
            'news_id' => $request->news_id
        ]);
        return response()->json($comment, 201);
    }
}
