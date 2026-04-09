<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller {
    public function store(Request $request, $newsId) {
        $request->validate(['body' => 'required|string|max:1000']);

        Comment::create([
            'user_id' => auth()->id(),
            'news_id' => $newsId,
            'body'    => $request->body,
        ]);

        return back()->with('success', 'Комментарий добавлен!');
    }

    public function destroy(Comment $comment) {
        if (auth()->id() === $comment->user_id || auth()->user()->role === 'admin') {
            $comment->delete();
        }
        return back()->with('success', 'Комментарий удалён');
    }
}