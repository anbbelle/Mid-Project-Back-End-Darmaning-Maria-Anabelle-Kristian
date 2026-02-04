<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['member', 'borrowingDetails.book']);

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->paginate(15);

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::all();
        $books = Book::where('stock', '>', 0)->get();
        return view('borrowings.create', compact('members', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'books' => 'required|array|min:1',
            'books.*.book_id' => 'required|exists:books,id',
            'books.*.quantity' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        
        try {
            // Validasi stock untuk semua buku
            foreach ($validated['books'] as $bookData) {
                $book = Book::find($bookData['book_id']);
                if ($book->stock < $bookData['quantity']) {
                    throw new \Exception("Stock buku '{$book->title}' tidak mencukupi. Stock tersedia: {$book->stock}");
                }
            }

            // Buat borrowing
            $borrowing = Borrowing::create([
                'member_id' => $validated['member_id'],
                'borrow_date' => $validated['borrow_date'],
                'status' => 'borrowed'
            ]);

            // Buat borrowing details dan kurangi stock
            foreach ($validated['books'] as $bookData) {
                $borrowing->borrowingDetails()->create([
                    'book_id' => $bookData['book_id'],
                    'quantity' => $bookData['quantity']
                ]);

                // Kurangi stock buku
                $book = Book::find($bookData['book_id']);
                $book->decrement('stock', $bookData['quantity']);
            }

            DB::commit();

            return redirect()->route('borrowings.index')
                ->with('success', 'Peminjaman berhasil dicatat.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'borrowingDetails.book']);
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Borrowing $borrowing)
    {
        // Edit hanya untuk update return date
        return view('borrowings.edit', compact('borrowing'));
    }

    /**
     * Process book return.
     */
    public function return(Borrowing $borrowing)
    {
        if ($borrowing->status == 'returned') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Peminjaman ini sudah dikembalikan.');
        }

        DB::beginTransaction();
        
        try {
            // Update status dan return date
            $borrowing->update([
                'status' => 'returned',
                'return_date' => Carbon::now()
            ]);

            // Kembalikan stock buku
            foreach ($borrowing->borrowingDetails as $detail) {
                $book = Book::find($detail->book_id);
                $book->increment('stock', $detail->quantity);
            }

            DB::commit();

            return redirect()->route('borrowings.index')
                ->with('success', 'Pengembalian buku berhasil dicatat.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Get borrowing history by member
     */
    public function history($memberId)
    {
        $member = Member::findOrFail($memberId);
        $borrowings = Borrowing::where('member_id', $memberId)
            ->with(['borrowingDetails.book'])
            ->latest()
            ->paginate(10);

        return view('borrowings.history', compact('member', 'borrowings'));
    }
}
