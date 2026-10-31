@extends('layouts.app')
@section('title', 'Manajemen Artikel')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-semibold">Manajemen Artikel</h1>
    <a href="{{ route('articles.create') }}" class="bg-blue-600 text-white py-2 px-6 rounded-full hover:bg-blue-700">Tambah Artikel</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @forelse ($articles as $article)
        <div class="bg-white p-4 rounded-lg shadow">
            @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover rounded mb-4">
            @endif
            <h2 class="text-xl font-semibold">{{ $article->title }}</h2>
            <p class="text-gray-600 mt-2">{{ Str::limit($article->content, 150) }}</p>
            <div class="flex items-center gap-4 mt-4 text-sm">
                <a href="{{ route('articles.show', $article) }}" class="text-blue-600 hover:underline">Baca</a>
                <a href="{{ route('articles.edit', $article) }}" class="text-yellow-600 hover:underline">Edit</a>
                <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <p class="col-span-full text-center text-gray-500">Belum ada artikel.</p>
    @endforelse
</div>
@endsection