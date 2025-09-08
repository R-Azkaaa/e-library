<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $categoryId = $request->input('category_id');

        $books = Book::with(['category','shelf'])
            ->search($search)          // pakai scopeSearch di model Book
            ->category($categoryId)    // pakai scopeCategory di model Book
            ->orderBy('title', 'asc')
            ->paginate(10);

        $categories = Category::all();

        return view('admin.books.index', compact('books', 'categories', 'search', 'categoryId'));
    }


    public function create()
    {
        $categories = Category::all();
        $shelves = Shelf::all();
        return view('admin.books.create', compact('categories','shelves'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_code'   => 'required|string|max:50|unique:books,book_code',
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'isbn'        => 'nullable|string|max:50',
            'year'        => 'nullable|integer',
            'category_id' => 'required|exists:categories,id',
            'shelf_id'    => 'required|exists:shelves,id',
            'stock'       => 'required|integer|min:0',
            'cover_path'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        // Upload cover jika ada
        $coverPath = null;
        if ($request->hasFile('cover_path')) {
            $coverPath = $request->file('cover_path')->store('covers', 'public');
        }

        Book::create([
            'book_code'   => $request->book_code,
            'title'       => $request->title,
            'author'      => $request->author,
            'isbn'        => $request->isbn,
            'year'        => $request->year,
            'category_id' => $request->category_id,
            'shelf_id'    => $request->shelf_id,
            'stock'       => $request->stock,
            'cover_path'  => $coverPath,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $shelves = Shelf::all();
        return view('admin.books.edit', compact('book','categories','shelves'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'book_code'   => 'required|string|max:50|unique:books,book_code,' . $book->id,
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'isbn'        => 'nullable|string|max:50',
            'year'        => 'nullable|integer',
            'category_id' => 'required|exists:categories,id',
            'shelf_id'    => 'required|exists:shelves,id',
            'stock'       => 'required|integer|min:0',
            'cover_path'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->only([
            'book_code','title','author','isbn','year',
            'category_id','shelf_id','stock','description'
        ]);

        if ($request->hasFile('cover_path')) {
            $data['cover_path'] = $request->file('cover_path')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
