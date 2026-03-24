<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::all();
        $members = Member::where('status', 'active')->get();

        // Create some active loans
        for ($i = 0; $i < 5; $i++) {
            $book = $books->random();
            $member = $members->random();
            $loanDate = now()->subDays(rand(1, 10));

            Loan::create([
                'loan_number' => 'LN-' . strtoupper(Str::random(8)),
                'book_id' => $book->id,
                'member_id' => $member->id,
                'loan_date' => $loanDate,
                'due_date' => $loanDate->copy()->addDays(14),
                'status' => 'borrowed',
            ]);
        }

        // Create some returned loans (on time)
        for ($i = 0; $i < 3; $i++) {
            $book = $books->random();
            $member = $members->random();
            $loanDate = now()->subDays(rand(20, 30));
            $returnDate = $loanDate->copy()->addDays(rand(7, 13));

            Loan::create([
                'loan_number' => 'LN-' . strtoupper(Str::random(8)),
                'book_id' => $book->id,
                'member_id' => $member->id,
                'loan_date' => $loanDate,
                'due_date' => $loanDate->copy()->addDays(14),
                'return_date' => $returnDate,
                'status' => 'returned',
            ]);
        }

        // Create some returned loans (overdue - with fines)
        for ($i = 0; $i < 2; $i++) {
            $book = $books->random();
            $member = $members->random();
            $loanDate = now()->subDays(rand(35, 45));
            $dueDate = $loanDate->copy()->addDays(14);
            $returnDate = $dueDate->copy()->addDays(rand(3, 10)); // Returned 3-10 days late
            $daysOverdue = $returnDate->diffInDays($dueDate);
            $fine = $daysOverdue * 10;

            Loan::create([
                'loan_number' => 'LN-' . strtoupper(Str::random(8)),
                'book_id' => $book->id,
                'member_id' => $member->id,
                'loan_date' => $loanDate,
                'due_date' => $dueDate,
                'return_date' => $returnDate,
                'status' => 'returned',
                'fine_amount' => $fine,
            ]);
        }

        // Create some overdue loans
        for ($i = 0; $i < 3; $i++) {
            $book = $books->random();
            $member = $members->random();
            $loanDate = now()->subDays(rand(20, 25));

            Loan::create([
                'loan_number' => 'LN-' . strtoupper(Str::random(8)),
                'book_id' => $book->id,
                'member_id' => $member->id,
                'loan_date' => $loanDate,
                'due_date' => $loanDate->copy()->addDays(14),
                'status' => 'overdue',
            ]);
        }
    }
}
