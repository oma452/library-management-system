<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of books for search.
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Search functionality (FR-10)
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Availability filter
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->available();
            }
        }

        $books = $query->paginate(12);
        $categories = Book::distinct()->pluck('category');

        return view('member.books.index', compact('books', 'categories'));
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book)
    {
        return view('member.books.show', compact('book'));
    }
}
