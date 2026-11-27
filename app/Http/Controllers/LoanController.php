<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        // Ambil semua data loan yang belum dikembalikands
        // 'with' digunakan untuk Eager Loading, agar lebih efisien
        $active_loans = Loan::with(['user', 'book'])
            ->whereNull('returned_date')
            ->latest()
            ->paginate(10);

        return view('admin.loans.index', compact('active_loans'));
    }

    /**
     * Memproses pengembalian buku.
     */
    public function returnBook(Loan $loan)
    {
        // 1. Otorisasi: Pastikan yang mengembalikan adalah user yang meminjam
        if (Auth::id() !== $loan->user_id) {
            abort(403);
        }

        // 2. Update catatan peminjaman
        $loan->returned_date = now();
        $loan->save();

        // 3. Update status bukunya menjadi 'available'
        $book = $loan->book;
        $book->increment('stock');

        return redirect()->route('dashboard')->with('success', 'Buku berhasil dikembalikan!');
    }
}
