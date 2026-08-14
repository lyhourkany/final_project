<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Payment;
use Illuminate\Console\Command;

class ResetBorrowings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'borrowings:reset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all borrowing records, clear fine payments, and restore book available stock';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        Payment::truncate();
        Borrowing::truncate();

        foreach (Book::all() as $book) {
            $book->update(['available_quantity' => $book->quantity]);
        }

        $this->info('All borrowing and payment records have been reset successfully.');
        $this->info('All book available quantities have been restored to full stock.');

        return Command::SUCCESS;
    }
}
