<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Loan Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; text-align: center; }
        .header { text-align: center; margin-bottom: 30px; }
        .date-range { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4CAF50; color: white; padding: 12px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .summary { margin-top: 30px; padding: 20px; background-color: #f9f9f9; border-radius: 5px; }
        .summary-item { margin: 10px 0; font-size: 16px; }
        .total-fines { color: #f00; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Library Loan Report</h1>
        <div class="date-range">
            Period: {{ date('F d, Y', strtotime($start_date)) }} - {{ date('F d, Y', strtotime($end_date)) }}
        </div>
    </div>

    <div class="summary">
        <div class="summary-item"><strong>Total Loans:</strong> {{ $total_loans }}</div>
        <div class="summary-item"><strong>Returned Loans:</strong> {{ $returned_loans }}</div>
        <div class="summary-item"><strong>Overdue Loans:</strong> {{ $overdue_loans }}</div>
        <div class="summary-item total-fines"><strong>Total Fines Collected:</strong> ${{ number_format($total_fines, 2) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Loan #</th>
                <th>Book Title</th>
                <th>Member</th>
                <th>Loan Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Fine</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loan->loan_number }}</td>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->member->name }}</td>
                <td>{{ date('M d, Y', strtotime($loan->loan_date)) }}</td>
                <td>{{ date('M d, Y', strtotime($loan->due_date)) }}</td>
                <td>{{ $loan->return_date ? date('M d, Y', strtotime($loan->return_date)) : '-' }}</td>
                <td>{{ ucfirst($loan->status) }}</td>
                <td>${{ number_format($loan->fine_amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Generated on: {{ date('F d, Y H:i:s') }}</p>
    </div>
</body>
</html>