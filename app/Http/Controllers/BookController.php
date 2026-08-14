<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $books = Book::with('category')  
            ->when($search, function ($query, $search) { // If a search term is provided, filter the books based on title, author, or ISBN
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")  // Search by title
                      ->orWhere('author', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");     // Search by author and International Standard Book Number
                });
            })
            ->when($categoryId, function ($query, $categoryId) { // If a category ID is provided, filter the books based on the selected category
                return $query->where('category_id', $categoryId);
            })
            ->latest()  // Order the books by the latest created or updated
            ->paginate(8);   // Paginate the results to show 8 books per page

        $categories = Category::all(); // Retrieve all categories for the category filter dropdown

        return view('books.index', compact('books', 'categories', 'search', 'categoryId'));  // Pass the books, categories, search term, and selected category ID to the view
    }

    public function create(Request $request)    // Show the form for creating a new book
    {
        $categories = Category::all();
        $selectedCategory = $request->query('category_id');
        return view('books.create', compact('categories', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:50', 'unique:books,isbn'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $validated['available_quantity'] = $validated['quantity'];

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book created successfully.');
    }

    public function show(Book $book)    // Display the specified book along with its category and borrowings
    {
        $book->load('category', 'borrowings.user');
        
        $userBorrowing = null;
        if (auth()->check()) {
            $userBorrowing = $book->borrowings()
                ->where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'approved'])
                ->first();
        }

        return view('books.show', compact('book', 'userBorrowing'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)  // Update the specified book in storage
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:50', 'unique:books,isbn,' . $book->id],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        // Adjust available quantity proportional to change in total quantity
        $quantityDiff = $validated['quantity'] - $book->quantity;
        $validated['available_quantity'] = max(0, $book->available_quantity + $quantityDiff);

        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)     // Remove the specified book from storage
    {
        if ($book->borrowings()->whereIn('status', ['pending', 'approved'])->count() > 0) {
            return redirect()->route('books.index')
                ->with('error', 'Cannot delete book with active or pending borrowings.');
        }

        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
