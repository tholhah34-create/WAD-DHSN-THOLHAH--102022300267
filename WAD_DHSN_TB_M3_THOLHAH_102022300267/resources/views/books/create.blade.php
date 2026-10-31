@extends('layouts.app')
@section('title', 'Tambah Buku Baru')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Tambah Buku ke Katalog</h1>
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Judul Buku</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('judul') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('isbn') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="2024" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                @error('tahun_terbit') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Pengarang</label>
                <input type="text" name="pengarang" value="{{ old('pengarang') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                @error('pengarang') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Kategori Literatur</label>
            <input type="text" name="kategori_literatur" value="{{ old('kategori_literatur') }}" placeholder="Contoh: Pemrograman, Fiksi, Sains" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('kategori_literatur') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('books.index') }}" class="bg-gray-200 text-gray-700 py-2 px-5 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="bg-blue-600 text-white py-2 px-5 rounded-lg hover:bg-blue-700 font-medium">Simpan Data</button>
        </div>
    </form>
</div>
@endsection