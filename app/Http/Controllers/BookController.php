<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // 🔍 GET ALL
    public function index()
    {
        $books = Book::all();

        return response()->json([
            'status' => true,
            'message' => 'Data semua buku',
            'data' => $books
        ]);
    }

    // 🔍 GET BY ID
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Buku tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => $book
        ]);
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ]);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Buku tidak ditemukan'
            ]);
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil diupdate',
            'data' => $book
        ]);
    }

    // ❌ DELETE
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Buku tidak ditemukan'
            ]);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}