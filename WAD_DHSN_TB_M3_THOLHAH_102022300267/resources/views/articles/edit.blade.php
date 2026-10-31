@extends('layouts.app')
@section('title', 'Edit Artikel')
@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-semibold mb-6">Edit Artikel</h1>
    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="title" class="block font-medium mb-2">Judul Artikel</label>
            <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" class="w-full p-3 border rounded-lg">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="content" class="block font-medium mb-2">Isi Artikel</label>
            <textarea name="content" id="content" rows="6" class="w-full p-3 border rounded-lg">{{ old('content', $article->content) }}</textarea>
            @error('content')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="image" class="block font-medium mb-2">Gambar Artikel</label>
            @if ($article->image)
                <p class="text-sm text-gray-500 mb-2">Gambar saat ini:</p>
                <img src="{{ asset('storage/' . $article->image) }}" class="w-64 h-40 object-cover rounded mb-3" alt="{{ $article->title }}">
            @endif
            <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)" class="w-full p-3 border rounded-lg">
            <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
            @error('image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
            <img id="preview" class="hidden w-64 h-40 object-cover rounded mt-3" alt="Preview">
        </div>
        <div class="flex gap-3">
            <a href="{{ route('articles.index') }}" class="bg-gray-300 py-2 px-6 rounded-full hover:bg-gray-400">Kembali</a>
            <button type="submit" class="bg-yellow-500 text-white py-2 px-6 rounded-full hover:bg-yellow-600">Update</button>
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