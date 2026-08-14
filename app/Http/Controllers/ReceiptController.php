<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    public function show(Borrowing $borrowing)
    {
        // Enforce ownership or staff access
        $user = Auth::user();
        if ($user->isStudent() && $borrowing->user_id !== $user->id) {
            abort(403, 'Unauthorized access to receipt.');
        }

        $borrowing->load(['user', 'book.category', 'approver', 'payment']);

        return view('receipts.show', compact('borrowing'));
    }
}
