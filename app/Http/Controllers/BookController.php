<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; 
use App\Models\Book;     


class BookController extends Controller {
    public function index(Request $r){
        $categories = Category::orderBy('name')->get();
        $books = Book::with(['category','shelf'])
            ->search($r->q)
            ->category($r->category)
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('books.index', compact('books','categories'));
    }

    public function show(Book $book){
        $book->load(['category','shelf']);
        abort_if($book->stock < 0, 404);
        return view('books.show', compact('book'));
    }

    public function search(Request $request){
        $query = Book::query();
        if ($request->has('title')) {
            $query->where('title', 'like', '%'.$request->title.'%');
        }
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        $books = $query->with('category')->paginate(12);
        return view('books.index', compact('books'));
}

}

