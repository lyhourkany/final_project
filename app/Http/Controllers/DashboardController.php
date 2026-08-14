<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Common stats
        $totalBooks = Book::count();
        $totalCategories = Category::count();

        if ($user->isAdmin()) {
            $totalLibrarians = User::where('role', 'librarian')->count();
            $activeLibrarians = User::where('role', 'librarian')->where('is_active', true)->count();
            $disabledLibrarians = User::where('role', 'librarian')->where('is_active', false)->count();
            $totalStudents = User::where('role', 'student')->count();
            $recentLibrarians = User::where('role', 'librarian')->latest()->take(5)->get();
            $totalFinesCollected = Payment::where('status', 'success')->sum('amount');

            return view('dashboard.admin', compact(
                'user', 'totalBooks', 'totalCategories', 'totalLibrarians',
                'activeLibrarians', 'disabledLibrarians', 'totalStudents',
                'recentLibrarians', 'totalFinesCollected'
            ));
        }

        if ($user->isLibrarian()) {
            $pendingBorrowings = Borrowing::where('status', 'pending')->count();
            $activeBorrowings = Borrowing::where('status', 'approved')->count();
            $overdueBorrowings = Borrowing::where('status', 'approved')
                ->where('due_at', '<', now())
                ->count();
            $totalFines = Borrowing::sum('fine_amount');
            $recentRequests = Borrowing::with(['user', 'book'])->latest()->take(8)->get();

            return view('dashboard.librarian', compact(
                'user', 'totalBooks', 'totalCategories', 'pendingBorrowings',
                'activeBorrowings', 'overdueBorrowings', 'totalFines', 'recentRequests'
            ));
        }

        // Student Dashboard
        $myActiveBorrowings = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->with('book')
            ->get();

        $myUnpaidFines = Borrowing::where('user_id', $user->id)
            ->where('fine_amount', '>', 0)
            ->where('payment_status', 'unpaid')
            ->sum('fine_amount');

        $myTotalBorrowingsCount = Borrowing::where('user_id', $user->id)->count();

        $featuredBooks = Book::with('category')->latest()->take(6)->get();

        return view('dashboard.student', compact(
            'user', 'myActiveBorrowings', 'myUnpaidFines',
            'myTotalBorrowingsCount', 'featuredBooks'
        ));
    }
}
