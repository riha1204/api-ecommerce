<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('book.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $favorites, // ← kirim objek favorite (ada book_id-nya)
        ]);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $favorite = Favorite::where('user_id', auth()->id())
            ->where('book_id', $request->book_id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json([
                'success'      => true,
                'is_favorited' => false,
                'message'      => 'Buku dihapus dari favorit.',
            ]);
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
        ]);

        return response()->json([
            'success'      => true,
            'is_favorited' => true,
            'message'      => 'Buku ditambahkan ke favorit.',
        ]);
    }

    // Cek apakah buku sudah difavoritkan
    public function check($bookId)
    {
        $isFavorite = Favorite::where('user_id', auth()->id())
            ->where('book_id', $bookId)
            ->exists();

        return response()->json(['is_favorited' => $isFavorite]);
    }

    public function destroy($bookId)
    {
        $deleted = Favorite::where('user_id', auth()->id())
            ->where('book_id', $bookId)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Favorit tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Buku dihapus dari favorit.',
        ]);
    }
}