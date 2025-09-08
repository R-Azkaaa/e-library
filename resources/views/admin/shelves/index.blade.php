@extends('layouts.app')

@section('title', 'Rak Buku')

@section('content')
    <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Daftar Rak Buku</h1>
            <a href="{{ route('admin.shelves.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Tambah Rak
            </a>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel --}}
        @if ($shelves->count())
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 rounded">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border-b">#</th>
                            <th class="p-3 border-b">Nama Rak</th>
                            <th class="p-3 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shelves as $shelf)
                            <tr>
                                <td class="p-3 border-b">{{ $loop->iteration }}</td>
                                <td class="p-3 border-b">{{ $shelf->name }}</td>
                                <td class="p-3 border-b text-center">
                                    <div class="flex justify-center space-x-3">
                                        <a href="{{ route('admin.shelves.edit', $shelf) }}"
                                            class="text-yellow-600 hover:underline">Edit</a>
                                        <form action="{{ route('admin.shelves.destroy', $shelf) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin hapus rak ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">Belum ada rak buku.</p>
        @endif
    </div>
@endsection
