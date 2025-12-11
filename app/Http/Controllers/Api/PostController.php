<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response; // Import Response class

class PostController extends Controller
{
    /**
     * Tampilkan daftar semua berita (posts).
     */
    public function index()
    {
        // Ambil semua berita, muat relasi user (penulis)
        // Menggunakan paginate() untuk skalabilitas yang lebih baik pada API
        $posts = Post::with('user:id,name')->latest()->paginate(10); 

        return response()->json([
            'status' => 'success',
            'message' => 'List of posts retrieved successfully',
            'data' => $posts // Mengembalikan hasil pagination
        ]);
    }

    // ---

    /**
     * Tampilkan detail berita tunggal.
     * Menggunakan Route Model Binding: Laravel otomatis mencari Post berdasarkan ID.
     * @param \App\Models\Post $post
     */
    public function show(Post $post)
    {
        // Muat relasi user (penulis berita) dan comments.user (penulis komentar)
        $post->load([
            'user:id,name', 
            'comments.user:id,name'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Post detail retrieved successfully',
            'data' => $post
        ]);
    }

    // ---

    /**
     * Simpan postingan baru. Membutuhkan autentikasi (misalnya, melalui token API).
     * @param \Illuminate\Http\Request $request
     */
    public function store(Request $request)
    {
        // Pengecekan otentikasi redundan (karena middleware 'auth:api' sudah ada), 
        // tetapi kita pastikan responsnya API-friendly jika ada celah.
        $user = auth()->user(); 
        if (!$user) {
            // Jika Anda tidak menggunakan middleware 'auth:api' pada rute ini, 
            // ini akan mengembalikan respons 401 JSON yang bersih.
            abort(Response::HTTP_UNAUTHORIZED, 'Unauthorized. User not logged in.'); 
        }

        // 1. Validasi Data Masuk
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            // Tambahkan validasi lain sesuai kebutuhan
        ]);

        // 2. Membuat Postingan melalui relasi user
        $post = $user->posts()->create($validatedData);

        // 3. Mengembalikan Respons Sukses
        return response()->json([
            'status' => 'success',
            'message' => 'Postingan berhasil dibuat.',
            // Muat relasi user untuk respons agar Flutter dapat menampilkan nama penulis
            'data' => $post->load('user:id,name') 
        ], Response::HTTP_CREATED); // Menggunakan konstanta 201 Created
    }

    // --- Anda dapat mengimplementasikan update dan delete di sini ---

    // public function update(Request $request, Post $post)
    // {
    //     // Anda harus menambahkan pengecekan otorisasi: $this->authorize('update', $post);
    // }

    // public function destroy(Post $post)
    // {
    //     // Anda harus menambahkan pengecekan otorisasi: $this->authorize('delete', $post);
    // }
}