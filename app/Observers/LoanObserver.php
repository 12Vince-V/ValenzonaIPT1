<?php

namespace App\Observers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;

class LoanObserver
{
    /**
     * Handle the Loan "created" event.
     */
    public function created(Loan $loan): void
    {
        // Update book availability when a new loan is created
        $book = Book::find($loan->book_id);
        if ($book) {
            $book->updateAvailability();
        }
    }

    /**
     * Handle the Loan "updated" event.
     */
    public function updated(Loan $loan): void
    {
        // If loan is returned, update book availability and calculate fines if overdue
        if ($loan->isDirty('status') && $loan->status === 'returned') {
            $book = Book::find($loan->book_id);
            if ($book) {
                $book->updateAvailability();
            }

            // Calculate fine if returned after due date
            if ($loan->return_date > $loan->due_date) {
                $daysOverdue = $loan->return_date->diffInDays($loan->due_date);
                $fineAmount = $daysOverdue * 10; // $10 per day fine
                
                $loan->fine_amount = $fineAmount;
                $loan->saveQuietly(); // Save without triggering observer again
            }
        }
    }

    /**
     * Handle the Loan "deleted" event.
     */
    public function deleted(Loan $loan): void
    {
        // Update book availability when a loan is deleted
        $book = Book::find($loan->book_id);
        if ($book) {
            $book->updateAvailability();
        }
    }
}