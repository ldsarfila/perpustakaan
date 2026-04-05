<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Rack;
use App\Services\BookService;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    protected BookService $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    /**
     * Display a listing of books
     */
    public function index(Request $request)
    {
        $query = Book::with(['category', 'rack']);

        // Search filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('author', 'like', "%{$request->search}%")
                  ->orWhere('isbn', 'like', "%{$request->search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Rack filter
        if ($request->filled('rack_id')) {
            $query->where('rack_id', $request->rack_id);
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->where('stock', '>', 0);
            } elseif ($request->status === 'unavailable') {
                $query->where('stock', 0);
            }
        }

        $books = $query->latest()->paginate(15);
        $categories = Category::all();
        $racks = Rack::all();

        return view('admin.books.index', compact('books', 'categories', 'racks'));
    }

    /**
     * Show the form for creating a new book
     */
    public function create()
    {
        $categories = Category::all();
        $racks = Rack::all();
        
        return view('admin.books.create', compact('categories', 'racks'));
    }

    /**
     * Store a newly created book
     */
    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        // Handle cover upload
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('books/covers', 'public');
        }

        $book = $this->bookService->create($data);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified book
     */
    public function show(Book $book)
    {
        $book->load(['category', 'rack', 'transactions.member']);
        
        return view('admin.books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified book
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        $racks = Rack::all();
        
        return view('admin.books.edit', compact('book', 'categories', 'racks'));
    }

    /**
     * Update the specified book
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        $data = $request->validated();

        // Handle cover upload
        if ($request->hasFile('cover')) {
            // Delete old cover
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('books/covers', 'public');
        }

        $this->bookService->update($book, $data);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified book
     */
    public function destroy(Book $book)
    {
        try {
            $this->bookService->delete($book);
            
            return redirect()->route('books.index')
                ->with('success', 'Buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('books.index')
                ->with('error', 'Gagal menghapus buku. Pastikan tidak ada transaksi aktif.');
        }
    }

    /**
     * Export books to Excel
     */
    public function export()
    {
        return $this->bookService->exportToExcel();
    }
}
