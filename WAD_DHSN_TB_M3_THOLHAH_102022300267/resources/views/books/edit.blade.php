@extends('layouts.app')
@section('title', 'Edit Data Buku')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Data Buku</h1>
    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Judul Buku</label>
            <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('judul') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('isbn') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                @error('tahun_terbit') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Pengarang</label>
                <input type="text" name="pengarang" value="{{ old('pengarang', $book->pengarang) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                @error('pengarang') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Kategori Literatur</label>
            <input type="text" name="kategori_literatur" value="{{ old('kategori_literatur', $book->kategori_literatur) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('kategori_literatur') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('books.index') }}" class="bg-gray-200 text-gray-700 py-2 px-5 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="bg-yellow-500 text-white py-2 px-5 rounded-lg hover:bg-yellow-600 font-medium">Update Data</button>
        </div>
    </form>
</div>
@endsection