<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller {
    public function index() {
        $books = Book::where('user_id', Auth::id())->latest()->get();
        return view('books.index', compact('books'));
    }

    public function create() {
        return view('books.create');
    }

    public function store(Request $request) {
        $request->validate(['title' => 'required', 'author' => 'required', 'published_year' => 'required|numeric']);
        Book::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'author' => $request->author,
            'published_year' => $request->published_year,
            'status' => 'tersedia',
        ]);
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book) {
        if ($book->user_id !== Auth::id()) abort(403);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book) {
        if ($book->user_id !== Auth::id()) abort(403);
        $book->update($request->all());
        return redirect()->route('books.index')->with('success', 'Data buku diperbarui!');
    }

    public function destroy(Book $book) {
        if ($book->user_id !== Auth::id()) abort(403);
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku dihapus!');
    }
}