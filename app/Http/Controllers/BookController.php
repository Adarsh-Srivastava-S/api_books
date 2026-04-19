<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * GET /books
     * List all books with pagination & search (excludes soft-deleted)
     */
    public function index(Request $request)
    {
        $query = Book::active(); // scope: _deleted = 0

        // Search by title or author
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter by author
        if ($request->filled('author')) {
            $query->where('author', 'like', '%' . $request->author . '%');
        }

        // Sorting
        $sortBy    = in_array($request->sort_by, ['title', 'author', 'price', 'published_date', 'created_at'])
                     ? $request->sort_by : 'created_at';
        $sortOrder = $request->sort_order === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = (int) $request->get('per_page', 10);
        $perPage = min(max($perPage, 1), 100); // clamp between 1–100

        $books = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Books fetched successfully',
            'data'    => $books->items(),
            'meta'    => [
                'current_page' => $books->currentPage(),
                'per_page'     => $books->perPage(),
                'total'        => $books->total(),
                'last_page'    => $books->lastPage(),
            ],
        ]);
    }

    /**
     * POST /books
     * Create a new book
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'price'          => 'required|numeric|min:0',
            'published_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->only(['title', 'author', 'price', 'published_date']);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('books/covers', 'public');
        }

        $book = Book::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
            'data'    => $book,
        ], 201);
    }

    /**
     * GET /books/{id}
     * Fetch a single book by ID
     */
    public function show($id)
    {
        $book = Book::active()->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Book fetched successfully',
            'data'    => $book,
        ]);
    }

    /**
     * PUT /books/{id}
     * Update an existing book
     */
    public function update(Request $request, $id)
    {
        $book = Book::active()->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'          => 'sometimes|required|string|max:255',
            'author'         => 'sometimes|required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'price'          => 'sometimes|required|numeric|min:0',
            'published_date' => 'sometimes|required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->only(['title', 'author', 'price', 'published_date']);

        // Handle cover image replacement
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')
                ->store('books/covers', 'public');
        }

        $book->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully',
            'data'    => $book->fresh(),
        ]);
    }

    /**
     * DELETE /books/{id}
     * Soft delete a book (_deleted = 1)
     */
    public function destroy($id)
    {
        $book = Book::active()->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found or already deleted',
            ], 404);
        }

        $book->softDelete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully',
        ]);
    }
}
