<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 1. GET /api/authors/{author}/books
    public function authorBooks(Author $author)
    {
        return response()->json($author->books, 200);
    }

    // 2. POST /api/authors/{author}/books
    public function storeForAuthor(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'descrition' => 'nullable|string',
        ]);

        $book = $author->books()->create($validated);

        return response()->json($book, 201);
    }

    // 3. GET /api/books/{book}/author
    public function bookAuthor(Book $book)
    {
        return response()->json($book->author, 200);
    }

    // 4. PUT /api/books/{book}/author
    public function updateAuthor(Request $request, Book $book)
    {
        $validated = $request->validate([
            'author_id' => 'required|exists:authors,id',
        ]);

        $book->update([
            'author_id' => $validated['author_id'],
        ]);

        return response()->json($book->fresh('author'), 200);
    }

    // 5. DELETE /api/books/{book}/author
    public function removeAuthor(Book $book)
    {
        $book->update([
            'author_id' => null,
        ]);

        return response()->json([
            'message' => 'Author removed from book successfully',
            'book' => $book,
        ], 200);
    }
}