<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transaction Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
        }

        .content {
            padding: 20px;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-top: 20px;
        }

        .transaction-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 14px;
        }

        .highlight {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Transaction Notification</h1>
            <p>Dear {{ $transaction->account->customer->name }},</p>
        </div>

        <div class="content">
            <p>A new transaction has been processed on your account. Here are the details:</p>

            <div class="transaction-details">
                <h3>Transaction Details</h3>
                <p><strong>Transaction Number:</strong> {{ $transaction->transaction_number }}</p>
                <p><strong>Type:</strong> {{ ucfirst($transaction->type) }}</p>
                <p><strong>Amount:</strong> ${{ number_format($transaction->amount, 2) }}</p>
                <p><strong>Date:</strong> {{ $transaction->transaction_date->format('M d, Y') }}</p>
                <p><strong>Balance After Transaction:</strong> ${{ number_format($transaction->balance_after, 2) }}</p>
                @if ($transaction->payment_method)
                    <p><strong>Payment Method:</strong> {{ $transaction->payment_method }}</p>
                @endif
                @if ($transaction->reference_number)
                    <p><strong>Reference Number:</strong> {{ $transaction->reference_number }}</p>
                @endif
                @if ($transaction->notes)
                    <p><strong>Notes:</strong> {{ $transaction->notes }}</p>
                @endif
            </div>

            <p>If you have any questions about this transaction, please contact our support team.</p>

            <p>Thank you for your business!</p>
        </div>

        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>

</html>
