<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Simpan komentar baru untuk berita tertentu.
     */
    public function store(Request $request, Post $post)
    {
        $validatedData = $request->validate([
            'content' => 'required|min:3',
        ]);

        // Pastikan user sudah login (middleware auth:api)
        $comment = $post->comments()->create([
            'user_id' => Auth::id(), // ID user yang sedang login
            'content' => $validatedData['content'],
        ]);

        // Muat relasi user untuk komentar yang baru dibuat
        $comment->load('user:id,name');

        return response()->json([
            'message' => 'Comment added successfully',
            'comment' => $comment,
        ], 201); // 201 Created
    }
}