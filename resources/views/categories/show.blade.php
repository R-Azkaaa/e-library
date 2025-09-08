@extends('layouts.app')

@section('content')
    @php
        use Illuminate\Support\Str;
        use Illuminate\Support\Facades\Storage;
    @endphp

    <div class="container mx-auto">
        <h2 class="text-2xl font-bold mb-4">Kategori: {{ $category->name }}</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($category->books as $book)
                <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                    {{-- Cover --}}
                    <div class="aspect-[3/4] bg-gray-100 flex items-center justify-center">
                        @php
                            $coverPath = Str::startsWith($book->cover, 'storage/')
                                ? asset($book->cover)
                                : Storage::url($book->cover);
                        @endphp

                        <img src="{{ $coverPath }}" alt="{{ $book->title }}" class="object-contain max-h-full w-full">
                    </div>

                    {{-- Info Buku --}}
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600">by {{ $book->author }}</p>
                        <a href="{{ route('books.show', $book->id) }}" class="text-blue-600 text-sm hover:underline">
                            Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            <a href="{{ url('/') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                ⬅ Kembali
            </a>
        </div>
    </div>
@endsection
