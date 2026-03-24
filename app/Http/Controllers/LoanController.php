<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Jobs\SendLoanConfirmationJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['book', 'member'])->latest()->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books = Book::where('available_quantity', '>', 0)->get();
        $members = Member::where('status', 'active')->get();
        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after:loan_date',
        ]);

        $validated['loan_number'] = 'LN-' . strtoupper(Str::random(8));
        $validated['status'] = 'borrowed';

        $loan = Loan::create($validated);

        // Dispatch job to send confirmation email (queued) with 5 second delay
        SendLoanConfirmationJob::dispatch($loan)->delay(now()->addSeconds(5));

        return redirect()->route('loans.index')
            ->with('success', 'Loan created successfully. Confirmation email will be sent.');
    }

    public function returnBook(Loan $loan)
    {
        $loan->update([
            'return_date' => now(),
            'status' => 'returned'
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Book returned successfully.');
    }

    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    public function markOverdue()
    {
        $overdueLoans = Loan::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);

        return redirect()->route('loans.index')
            ->with('success', "$overdueLoans loans marked as overdue.");
    }
}
