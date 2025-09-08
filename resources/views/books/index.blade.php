@extends('layouts.app')
@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">
        <form class="flex gap-2 mb-6">
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul..."
                class="flex-1 rounded-lg border px-4 py-3">
            <select name="category" class="rounded-lg border px-3">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <button class="rounded-lg px-4 py-3 bg-black text-white">Filter</button>
        </form>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            @foreach ($books as $b)
                <a href="{{ route('books.show', $b) }}" class="border rounded-xl hover:shadow overflow-hidden">
                    <img src="{{ $b->cover_path ? asset('storage/' . $b->cover_path) : 'https://placehold.co/600x800?text=Cover' }}"
                        class="w-full aspect-[3/4] object-cover">
                    <div class="p-3">
                        <div class="font-semibold line-clamp-2">{{ $b->title }}</div>
                        <div class="text-sm text-gray-500">{{ $b->author }}</div>
                        <div class="text-xs mt-1">Stok: {{ $b->stock }}</div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $books->links() }}</div>
    </div>
@endsection
