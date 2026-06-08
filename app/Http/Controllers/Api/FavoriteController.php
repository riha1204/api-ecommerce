<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        return Favorite::with('book')
            ->where('user_id', auth()->id())
            ->get();
    }

    public function store(Request $request)
    {
        return Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id
        ]);
    }

    public function destroy($id)
    {
        Favorite::where('user_id', auth()->id())
            ->where('book_id', $id)
            ->delete();

        return response()->json([
            'message' => 'Favorit dihapus'
        ]);
    }
}