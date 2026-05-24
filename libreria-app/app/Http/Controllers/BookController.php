<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return Book::with('category')->latest()->get();
    }

    public function store(Request $request)
    {
        try {
            $imagePath = null;

            if ($request->hasFile('cover')) {
                $imagePath = $request->file('cover')
                                     ->store('books', 'public');
            }

            $book = Book::create([
                'name' => $request->name,
                'author' => $request->author,
                'editorial' => $request->editorial,
                'edition' => $request->edition,
                'release_date' => $request->release_date,
                'cover' => $imagePath,
                'category_id' => $request->category_id
            ]);

            return response()->json([
                'success' => true,
                'book' => $book
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        Book::destroy($id);

        return response()->json([
            'success' => true
        ]);
    }
}