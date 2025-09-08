<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Book;                       
use App\Models\Loan;                         
use Illuminate\Support\Facades\DB;           
use Illuminate\Validation\ValidationException; 

class LoanController extends Controller {
    public function store(Request $r){
        $data = $r->validate([
            'book_id'       => ['required','exists:books,id'],
            'borrower_name' => ['required','string','max:120'],
            'borrower_id'   => ['required','string','max:60'],
            'phone'         => ['required','string','max:20'], // ✅ tambah validasi
            'borrowed_at'   => ['required','date'],
            'due_at'        => ['nullable','date','after_or_equal:borrowed_at'],
        ]);


        DB::transaction(function() use ($data){
            $book = Book::lockForUpdate()->find($data['book_id']);
            if($book->stock <= 0){
                throw ValidationException::withMessages(['book_id' => 'Stok habis.']);
            }
            $book->decrement('stock');

            Loan::create(array_merge($data, ['status'=>'borrowed']));
        });

        return back()->with('success','Peminjaman berhasil dicatat. Silakan ambil buku di rak Dan Konfirmasi ke Admin.');
    }
}
