<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Menampilkan halaman daftar semua buku.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // ... (bagian query pencarian)
        $query = Book::query();
        if ($request->has('search') && $request->input('search') != '') {
            $search = $request->input('search');
            $query->where('title', 'like', '%' . $search . '%')
                ->orWhere('author', 'like', '%' . $search . '%');
        }
        $books = $query->paginate(10);

        // AMBIL DATA PINJAMAN PENGGUNA YANG SEDANG LOGIN
        $my_loans = Loan::where('user_id', auth()->id())
            ->whereNull('returned_date')
            ->get();

        // KIRIM SEMUA DATA KE VIEW
        return view('dashboard', [
            'books' => $books,
            'my_loans' => $my_loans
        ]);
    }

    /**
     * Menampilkan formulir untuk membuat buku baru.
     */
    public function create()
    {
        $publishers = Publisher::all();
        return view('books.create', compact('publishers'));
    }

    /**
     * Menyimpan buku baru ke dalam database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|numeric|min:1000',
            'stock' => 'required|integer|min:0',
            'publisher_id' => 'required|exists:publishers,id',
        ]);

        Book::create($request->all());

        // UBAH REDIRECT KE DASHBOARD
        return redirect()->route('dashboard')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan formulir untuk mengedit buku.
     */
    public function edit(Book $book)
    {
        $publishers = Publisher::all();
        return view('books.edit', compact('book', 'publishers'));
    }

    /**
     * Memperbarui data buku di database.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|numeric|min:1000',
            'stock' => 'required|integer|min:0',
            'publisher_id' => 'required|exists:publishers,id',
        ]);

        $book->update($request->all());

        // UBAH REDIRECT KE DASHBOARD
        return redirect()->route('dashboard')->with('success', 'Data buku berhasil diubah!');
    }

    /**
     * Menghapus buku dari database.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        // UBAH REDIRECT KE DASHBOARD
        return redirect()->route('dashboard')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Memproses peminjaman buku oleh pengguna yang sedang login.
     */
    public function borrow(Book $book)
    {
        $loan_limit = 3;
        $current_loans_count = Loan::where('user_id', Auth::id())->whereNull('returned_date')->count();

        if ($current_loans_count >= $loan_limit) {
            return redirect()->route('dashboard')->with('error', 'Anda sudah mencapai batas maksimal peminjaman buku!');
        }

        if ($book->stock <= 0) {
            return redirect()->route('dashboard')->with('error', 'Buku sedang tidak tersedia!');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrowed_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        $book->decrement('stock');

        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam!');
    }
}
