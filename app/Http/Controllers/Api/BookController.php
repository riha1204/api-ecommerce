<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // Katalog: filter kategori atau search
        if ($request->filled('category') || $request->filled('search')) {
            $query = Book::with('category');

            if ($request->filled('category')) {
                $query->whereHas('category', fn($q) =>
                    $q->where('slug', $request->category)
                );
            }

            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('author', 'like', '%' . $request->search . '%');
                });
            }

            return response()->json($query->paginate(10));
        }

        // Home: return 3 section sekaligus
        return response()->json([
            'rekomendasi' => Book::with('category')->where('section', 'rekomendasi')->limit(10)->get(),
            'best_seller' => Book::with('category')->where('section', 'best_seller')->limit(10)->get(),
            'populer'     => Book::with('category')->where('section', 'populer')->limit(10)->get(),
        ]);
    }

    public function show($id)
    {
        return response()->json(
            Book::with('category')->findOrFail($id)
        );
    }
}