<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    //tampilin daftar buku
    public function index(Request $request)
    {
        $query = Book::with('category');

        //filter kategori
        if ($request->has('category_id') && $request->category_id != '') {
            $query->byCategory($request->category_id);
        }

        //search
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        $books = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    //tampilin form tambahin buku
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    //simpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'author' => 'required|string|max:100',
            'isbn' => 'required|string|max:20|unique:books,isbn',
            'publisher' => 'required|string|max:100',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string'
        ]);

        //upload cover image
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('book-covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    //tampilin detail buku
    public function show(Book $book)
    {
        $book->load('category', 'borrowingDetails.borrowing.member');
        return view('books.show', compact('book'));
    }

    //tampilin form edit buku
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    //update data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'author' => 'required|string|max:100',
            'isbn' => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'publisher' => 'required|string|max:100',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string'
        ]);

        //upload cover image baru kalau ada
        if ($request->hasFile('cover_image')) {
            //hapus cover lama kalau ada
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('book-covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    //hapus buku dari database
    public function destroy(Book $book)
    {
        //validasi kalau buku lagi dipinjam
        if ($book->isBorrowed()) {
            return redirect()->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam.');
        }

        //hapus cover image kalau ada
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
