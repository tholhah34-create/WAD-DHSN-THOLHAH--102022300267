@extends('layouts.app')
@section('title', 'Katalog Buku Perpustakaan')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-semibold">Katalog & Data Buku</h1>
    <a href="{{ route('books.create') }}" class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 font-medium">+ Tambah Buku</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 text-left">
        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-500">
            <tr>
                <th class="px-6 py-3">No</th>
                <th class="px-6 py-3">Judul</th>
                <th class="px-6 py-3">ISBN</th>
                <th class="px-6 py-3">Tahun Terbit</th>
                <th class="px-6 py-3">Pengarang</th>
                <th class="px-6 py-3">Kategori Literatur</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm">
            @forelse ($books as $index => $book)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $book->judul }}</td>
                    <td class="px-6 py-4">{{ $book->isbn }}</td>
                    <td class="px-6 py-4">{{ $book->tahun_terbit }}</td>
                    <td class="px-6 py-4">{{ $book->pengarang }}</td>
                    <td class="px-6 py-4"><span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-0.5 rounded">{{ $book->kategori_literatur }}</span></td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('books.edit', $book) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada data buku di katalog.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection