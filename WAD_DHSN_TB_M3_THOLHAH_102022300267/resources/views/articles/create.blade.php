@extends('layouts.app')
@section('title', 'Tambah Artikel')
@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-semibold mb-6">Buat Artikel Baru</h1>
    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
        @csrf
        <div class="mb-4">
            <label for="title" class="block font-medium mb-2">Judul Artikel</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="Masukkan judul artikel" class="w-full p-3 border rounded-lg">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="content" class="block font-medium mb-2">Isi Artikel</label>
            <textarea name="content" id="content" rows="6" placeholder="Masukkan isi artikel" class="w-full p-3 border rounded-lg">{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="image" class="block font-medium mb-2">Gambar Artikel</label>
            <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)" class="w-full p-3 border rounded-lg">
            @error('image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
            <img id="preview" class="hidden w-64 h-40 object-cover rounded mt-3" alt="Preview">
        </div>
        <div class="flex gap-3">
            <a href="{{ route('articles.index') }}" class="bg-gray-300 py-2 px-6 rounded-full hover:bg-gray-400">Kembali</a>
            <button type="submit" class="bg-green-600 text-white py-2 px-6 rounded-full hover:bg-green-700">Simpan</button>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    } else {
        preview.src = '';
        preview.classList.add('hidden');
    }
}
</script>
@endsection