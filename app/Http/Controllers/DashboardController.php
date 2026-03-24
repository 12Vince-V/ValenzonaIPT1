<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Get statistics for dashboard
        $totalBooks = Book::count();
        $availableBooks = Book::sum('available_quantity');
        $totalMembers = Member::where('status', 'active')->count();
        $activeLoans = Loan::whereIn('status', ['borrowed', 'overdue'])->count();
        $overdueLoans = Loan::where('status', 'overdue')->count();
        
        // Get recent loans
        $recentLoans = Loan::with(['book', 'member'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBooks', 
            'availableBooks', 
            'totalMembers', 
            'activeLoans', 
            'overdueLoans', 
            'recentLoans'
        ));
    }
}