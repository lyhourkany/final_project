<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    /**
     * Librarian/Admin view of all borrowings
     */
    public function index(Request $request)     // Display a listing of the borrowings with optional filtering by status and search term
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $borrowings = Borrowing::with(['user', 'book', 'approver', 'payment'])      
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('student_id', 'like', "%{$search}%");
                })->orWhereHas('book', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings', 'status', 'search'));
    }

    /**
     * Student view of personal borrowing history
     */
    public function history()       // Display the authenticated student's borrowing history
    {
        $user = Auth::user();
        $borrowings = Borrowing::where('user_id', $user->id)
            ->with(['book', 'payment'])
            ->latest()
            ->paginate(8);

        return view('borrowings.history', compact('borrowings'));
    }

    /**
     * Student requests to borrow a book
     */
    public function store(Request $request)     // Handle the borrowing request from a student
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $book = Book::findOrFail($request->book_id);
        $user = Auth::user();

        if ($book->available_quantity < 1) {    // Check if the book is available for borrowing
            return back()->with('error', 'Sorry, this book is currently out of stock.');   
        }

        // Check if student already has a pending or active borrowing for this book
        $existing = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have an active request or borrowed copy of this book.');
        }

        Borrowing::create([     // Create a new borrowing record with status 'pending' and no fine amount
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
            'fine_amount' => 0.00,
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('borrowings.history')
            ->with('success', 'Borrow request submitted successfully! Awaiting librarian approval.');
    }

    /**
     * Librarian approves borrowing request
     */
    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Only pending borrowing requests can be approved.');
        }

        $book = $borrowing->book;

        if ($book->available_quantity < 1) {
            return back()->with('error', 'Cannot approve: Book is out of stock.');
        }

        // Decrement available book quantity
        $book->decrement('available_quantity');

        $borrowing->update([
            'status' => 'approved',
            'borrowed_at' => now(),
            'due_at' => now()->addDays(7), // 7 days borrowing period
            'fine_amount' => 2.00, // $2.00 borrowing fee required upon librarian approval
            'payment_status' => 'unpaid',
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Borrowing request approved! Student owes $2.00 borrowing fee (payable via ABA PayWay).');
    }

    /**
     * Librarian rejects borrowing request
     */
    public function reject(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Only pending borrowing requests can be rejected.');
        }

        $borrowing->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Borrowing request rejected.');
    }

    /**
     * Librarian marks book returned & calculates late fine
     */
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Only approved active borrowings can be returned.');
        }

        $returnedAt = now();
        $fineAmount = 0.00;

        // Calculate late fine ($1.50 per day overdue)
        if ($borrowing->due_at && $returnedAt->gt($borrowing->due_at)) {
            $daysOverdue = (int) ceil($returnedAt->diffInMinutes($borrowing->due_at) / 1440);
            $fineAmount = max(1.50, $daysOverdue * 1.50);
        }

        // Increment available book quantity
        $borrowing->book->increment('available_quantity');

        $borrowing->update([
            'status' => 'returned',
            'returned_at' => $returnedAt,
            'fine_amount' => $fineAmount,
            'payment_status' => $fineAmount > 0 ? 'unpaid' : 'paid',
        ]);

        $msg = 'Book marked as returned successfully.';
        if ($fineAmount > 0) {
            $msg .= " A late fine of $" . number_format($fineAmount, 2) . " has been assessed.";
        }

        return back()->with('success', $msg);
    }
}
