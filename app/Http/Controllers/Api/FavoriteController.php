<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // GET /favorites
    public function index()
    {
        $favorites = Favorite::with('book')
            ->where('user_id', auth()->id())
            ->get()
            ->map(fn($fav) => $fav->book);  

        return response()->json([
            'success' => true,
            'data'    => $favorites,
        ]);
    }

    // POST /favorites/toggle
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

    // DELETE /favorites/{bookId}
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