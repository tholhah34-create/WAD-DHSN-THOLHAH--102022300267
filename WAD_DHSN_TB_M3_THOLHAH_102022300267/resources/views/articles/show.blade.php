@extends('layouts.app')
@section('title', $article->title)
@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    @if ($article->image)
        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full max-h-96 object-cover rounded mb-6">
    @endif
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-3xl font-bold">{{ $article->title }}</h1>
        <span class="text-sm text-gray-500">{{ $article->created_at->format('d M Y, H:i') }}</span>
    </div>
    <p class="leading-relaxed whitespace-pre-line">{{ $article->content }}</p>
    <a href="{{ route('articles.index') }}" class="inline-block mt-6 bg-gray-300 py-2 px-6 rounded-full hover:bg-gray-400">Kembali</a>
</div>
@endsection