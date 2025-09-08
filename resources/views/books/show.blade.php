@extends('layouts.app')
@section('content')
    <div class="max-w-5xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8">
        {{-- Cover Buku --}}
        <img src="{{ $book->cover_path ? asset('storage/' . $book->cover_path) : 'https://placehold.co/600x800?text=Cover' }}"
            class="w-full rounded-xl aspect-[3/4] object-contain max-h-[600px]">

        {{-- Detail Buku --}}
        <div>
            <h1 class="text-2xl font-bold mb-1">{{ $book->title }}</h1>
            <div class="text-gray-600 mb-2">
                {{ $book->author }}
                @if ($book->year)
                    • {{ $book->year }}
                @endif
            </div>
            <div class="text-sm mb-1">Kode Buku: <b>{{ $book->book_code }}</b></div>
            <div class="text-sm mb-1">Kategori: <b>{{ $book->category->name }}</b></div>
            <div class="text-sm mb-1">Rak: <b>{{ $book->shelf->name }}</b></div>
            <div class="text-sm mb-4">Stok: <b>{{ $book->stock }}</b></div>
            <p class="mb-6">{{ $book->description }}</p>

            {{-- Form Peminjaman --}}
            <form action="{{ route('loans.store') }}" method="POST" class="space-y-3 border rounded-xl p-4">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div>
                    <label class="text-sm">Nama Peminjam</label>
                    <input name="borrower_name" class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <div>
                    <label class="text-sm">NIM / No Identitas</label>
                    <input name="borrower_id" class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <div>
                    <label class="text-sm">No HP</label>
                    <input name="phone" class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm">Tanggal Pinjam</label>
                        <input type="date" name="borrowed_at" class="w-full border rounded-lg px-3 py-2" required
                            value="{{ now()->toDateString() }}">
                    </div>
                    <div>
                        <label class="text-sm">Estimasi Kembali</label>
                        <input type="date" name="due_at" class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>

                <button class="px-4 py-2 rounded-lg bg-black text-white" @disabled($book->stock <= 0)>
                    @if ($book->stock > 0)
                        Pinjam Buku
                    @else
                        Stok Habis
                    @endif
                </button>
            </form>

            @if (session('success'))
                <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
            @endif
            @error('book_id')
                <div class="mt-4 p-3 bg-red-100 rounded">{{ $message }}</div>
            @enderror
        </div>
    </div>
@endsection
