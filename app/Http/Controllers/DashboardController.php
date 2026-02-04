<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        //statistik umum
        $totalBooks = Book::sum('stock');
        $totalMembers = Member::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $totalBorrowedBooks = Borrowing::where('status', 'borrowed')
            ->with('borrowingDetails')
            ->get()
            ->sum(function($borrowing) {
                return $borrowing->borrowingDetails->sum('quantity');
            });

        //kategori terpopuler
        $popularCategories = Category::withCount(['books' => function($query) {
            $query->has('borrowingDetails');
        }])->orderBy('books_count', 'desc')->take(5)->get();

        //buku terpopuler (paling sering dipinjam)
        $popularBooks = Book::withCount('borrowingDetails')
            ->orderBy('borrowing_details_count', 'desc')
            ->take(5)
            ->get();

        //peminjaman terbaru
        $recentBorrowings = Borrowing::with(['member', 'borrowingDetails.book'])
            ->latest()
            ->take(5)
            ->get();

        //member paling aktif
        $activeMembers = Member::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        //statistik bulanan
        $monthlyBorrowings = Borrowing::whereYear('borrow_date', Carbon::now()->year)
            ->selectRaw('MONTH(borrow_date) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month');

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'activeBorrowings',
            'totalBorrowedBooks',
            'popularCategories',
            'popularBooks',
            'recentBorrowings',
            'activeMembers',
            'monthlyBorrowings'
        ));
    }
}
