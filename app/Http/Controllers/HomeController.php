<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; 
use App\Models\Book;     

class HomeController extends Controller {
    public function index()
    {
        $categories = Category::withCount('books')->get();
        // $categories = Category::all();
        $books = Book::latest()->take(8)->get();
        return view('welcome', compact('categories', 'books'));
    }
}

