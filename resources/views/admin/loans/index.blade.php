@extends('admin.layout')

@section('title', 'Daftar Peminjaman')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 border">Kode Buku</th>
                    <th class="px-4 py-2 border">Judul</th>
                    <th class="px-4 py-2 border">Peminjam</th>
                    <th class="px-4 py-2 border">Tanggal Pinjam</th>
                    <th class="px-4 py-2 border">Jatuh Tempo</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $loan->book->book_code }}</td>
                        <td class="px-4 py-2 border">{{ $loan->book->title }}</td>
                        <td class="px-4 py-2 border">{{ $loan->borrower_name }} ({{ $loan->borrower_id }})</td>
                        <td class="px-4 py-2 border">{{ $loan->borrowed_at }}</td>
                        <td class="px-4 py-2 border">{{ $loan->due_at ?? '-' }}</td>
                        <td class="px-4 py-2 border">
                            @if ($loan->status === 'borrowed')
                                <span class="text-yellow-600">Dipinjam</span>
                            @else
                                <span class="text-green-600">Dikembalikan</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 border space-x-2">
                            @if ($loan->status === 'borrowed')
                                <form action="{{ route('admin.loans.return', $loan->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-blue-600 hover:underline"
                                        onclick="return confirm('Yakin ingin mengembalikan buku ini?')">
                                        Tandai Dikembalikan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-2 border text-center text-gray-500">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $loans->links() }}
        </div>

        {{-- Tombol kembali ke dashboard di pojok kanan bawah --}}
        <div class="fixed bottom-6 right-6">
            <a href="{{ route('admin.dashboard') }}"
                class="px-4 py-2 bg-gray-700 text-white rounded shadow hover:bg-gray-800">
                ⬅️ Kembali
            </a>
        </div>
    </div>
@endsection
