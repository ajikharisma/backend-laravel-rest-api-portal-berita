<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index() {
        return News::with('user','comments.user')->get();
    }

    public function show($id) {
        return News::with('user','comments.user')->findOrFail($id);
    }

    public function store(Request $request) {
        $news = News::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id()
        ]);

        return response()->json($news, 201);
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        // validasi user yang edit
        if ($news->user_id !== auth()->id()) {
            return response()->json(['error' => 'Tidak diizinkan'], 403);
        }

        $news->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json(['message' => 'Berita berhasil diupdate', 'news' => $news]);
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // validasi user yang hapus
        if ($news->user_id !== auth()->id()) {
            return response()->json(['error' => 'Tidak diizinkan'], 403);
        }

        $news->delete();

        return response()->json(['message' => 'Berita berhasil dihapus']);
    }
}
