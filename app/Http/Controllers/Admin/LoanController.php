<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Menampilkan daftar semua peminjaman
     */
    public function index()
    {
        $loans = Loan::with('book')->latest()->paginate(20);
        return view('admin.loans.index', compact('loans'));
    }

    /**
     * (opsional) Menampilkan detail satu peminjaman
     */
    public function show(Loan $loan)
    {
        return view('admin.loans.show', compact('loan'));
    }

    /**
     * Update status peminjaman (misalnya untuk approve atau edit durasi).
     */
    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'due_at' => 'nullable|date|after_or_equal:borrowed_at',
            'status' => 'required|in:borrowed,returned',
            'phone'  => 'nullable|string|max:20', // ✅ bisa edit no HP dari admin
        ]);

        $loan->update($request->only(['due_at','status','phone']));


        return back()->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    /**
     * Hapus data peminjaman
     */
    public function destroy(Loan $loan)
    {
        $loan->delete();
        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Proses pengembalian buku
     */
    public function return(Loan $loan)
    {
        if ($loan->status === 'returned') {
            return back()->with('info', 'Buku ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status'      => 'returned',
                'returned_at' => now()->toDateString(),
            ]);

            $loan->book()->lockForUpdate()->first()->increment('stock');
        });

        return back()->with('success', 'Buku telah dikembalikan.');
    }
}
