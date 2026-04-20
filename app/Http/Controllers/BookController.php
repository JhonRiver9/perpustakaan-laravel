<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BookImport;

class BookController extends Controller
{
    // ✅ Tampilkan semua buku
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('books.index', compact('books'));
    }

    // ✅ Form tambah buku
    public function create()
    {
        return view('books.create');
    }

    // ✅ Simpan data buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer',
            'kondisi' => 'required|in:baik,sedang,rusak',
            'sinopsis' => 'nullable|string',
        ]);

        $validated['status'] = 'tersedia';

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // ✅ Form edit
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // ✅ Update data
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer',
            'kondisi' => 'required|in:baik,sedang,rusak',
            'sinopsis' => 'nullable|string',
            'status' => 'required|in:tersedia,dipinjam',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    // ✅ Hapus data
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }

    // ✅ IMPORT EXCEL
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new BookImport, $request->file('file'));

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diimport!');
    }
}