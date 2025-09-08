@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Kategori -->
        <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-green-600">
            <div class="text-3xl font-extrabold text-green-700">
                {{ \App\Models\Category::count() }}
            </div>
            <div class="mt-2 text-gray-700 font-medium">Kategori</div>
        </div>

        <!-- Rak Buku -->
        <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-blue-600">
            <div class="text-3xl font-extrabold text-blue-700">
                {{ \App\Models\Shelf::count() }}
            </div>
            <div class="mt-2 text-gray-700 font-medium">Rak Buku</div>
        </div>

        <!-- Buku -->
        <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-yellow-500">
            <div class="text-3xl font-extrabold text-yellow-600">
                {{ \App\Models\Book::count() }}
            </div>
            <div class="mt-2 text-gray-700 font-medium">Buku</div>
        </div>

        <!-- Dipinjam -->
        <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-red-600">
            <div class="text-3xl font-extrabold text-red-700">
                {{ \App\Models\Loan::where('status', 'borrowed')->count() }}
            </div>
            <div class="mt-2 text-gray-700 font-medium">Dipinjam</div>
        </div>
    </div>
@endsection
