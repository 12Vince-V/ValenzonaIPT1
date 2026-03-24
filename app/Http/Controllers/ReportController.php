<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function generateLoanReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $loans = Loan::with(['book', 'member'])
            ->whereBetween('loan_date', [$request->start_date, $request->end_date])
            ->get();

        $data = [
            'loans' => $loans,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_loans' => $loans->count(),
            'returned_loans' => $loans->where('status', 'returned')->count(),
            'overdue_loans' => $loans->where('status', 'overdue')->count(),
            'total_fines' => $loans->sum('fine_amount'),
        ];

        $pdf = Pdf::loadView('reports.loan-report', $data);
        return $pdf->download('loan-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function generateInventoryReport()
    {
        $books = Book::with('category')->get();
        
        $data = [
            'books' => $books,
            'total_books' => $books->count(),
            'total_copies' => $books->sum('quantity'),
            'available_copies' => $books->sum('available_quantity'),
            'borrowed_copies' => $books->sum('quantity') - $books->sum('available_quantity'),
            'generated_at' => now(),
        ];

        $pdf = Pdf::loadView('reports.inventory-report', $data);
        return $pdf->download('inventory-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function generateMemberReport(Member $member)
    {
        $loans = $member->loans()->with('book')->latest()->get();
        
        $data = [
            'member' => $member,
            'loans' => $loans,
            'total_loans' => $loans->count(),
            'active_loans' => $loans->whereIn('status', ['borrowed', 'overdue'])->count(),
            'total_fines' => $member->fines()->where('paid', false)->sum('amount'),
        ];

        $pdf = Pdf::loadView('reports.member-report', $data);
        return $pdf->download('member-report-' . $member->member_id . '.pdf');
    }
}