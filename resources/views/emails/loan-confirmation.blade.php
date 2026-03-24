<!DOCTYPE html>
<html>
<head>
    <title>Loan Confirmation</title>
</head>
<body>
    <h2>Library Loan Confirmation</h2>
    
    <p>Dear {{ $loan->member->name }},</p>
    
    <p>This email confirms that you have borrowed the following book from our library:</p>
    
    <div style="background-color: #f9f9f9; padding: 20px; margin: 20px 0;">
        <p><strong>Loan Number:</strong> {{ $loan->loan_number }}</p>
        <p><strong>Book Title:</strong> {{ $loan->book->title }}</p>
        <p><strong>Author:</strong> {{ $loan->book->author }}</p>
        <p><strong>Loan Date:</strong> {{ $loan->loan_date->format('F d, Y') }}</p>
        <p><strong>Due Date:</strong> {{ $loan->due_date->format('F d, Y') }}</p>
    </div>
    
    <p>Please return the book on or before the due date to avoid late fees.</p>
    
    <p>Thank you for using our library services!</p>
    
    <hr>
    <p style="color: #666; font-size: 12px;">
        This is an automated message. Please do not reply to this email.
    </p>
</body>
</html>