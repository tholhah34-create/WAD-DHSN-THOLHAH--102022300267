<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'              => 'required|string|max:255',
            'isbn'               => 'required|string|unique:books,isbn|max:50',
            'tahun_terbit'       => 'required|numeric|digits:4',
            'pengarang'          => 'required|string|max:255',
            'kategori_literatur' => 'required|string|max:100',
        ]);

        Book::create($request->all());
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan ke katalog!');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul'              => 'required|string|max:255',
            'isbn'               => 'required|string|max:50|unique:books,isbn,' . $book->id,
            'tahun_terbit'       => 'required|numeric|digits:4',
            'pengarang'          => 'required|string|max:255',
            'kategori_literatur' => 'required|string|max:100',
        ]);

        $book->update($request->all());
        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus dari katalog!');
    }
}