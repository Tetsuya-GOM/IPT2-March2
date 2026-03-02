<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index', [
            'accounts' => $accounts
        ]);
    }

    public function generateAllSOAs(Request $request)
    {
        $accountIds = $request->input('account_ids', []);

        if (!empty($accountIds)) {
            $accounts = Account::with('customer')->whereIn('id', $accountIds)->get();
        } else {
            $accounts = $this->getAccountsForSOA();
        }

        $count = $accounts->count();

        foreach ($accounts as $account) {
            Log::info("Generating SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");
            $mail = new \App\Mail\StatementOfAccountMail($account);
            Mail::to($account->customer->email)->queue($mail);
        }

        $label = Str::plural('SOA', $count);
        return redirect()->route('soa.index')->with('status', "{$count} {$label} have been queued and will be sent shortly.");
    }

    public function generateSOA(Account $account)
    {
        Log::info("Generating individual SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");

        $mail = new \App\Mail\StatementOfAccountMail($account);
        Mail::to($account->customer->email)->queue($mail);

        return redirect()->route('soa.index')->with('status', "SOA for account {$account->account_number} has been queued and will be sent shortly.");
    }

    private function getAccountsForSOA()
    {
        return Account::with('customer', 'transactions')->get();
    }

    public function downloadReportPdf(Request $request)
    {
        set_time_limit(120);

        $year  = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $months = [
            1 => 'January', 2 => 'February', 3 => 'March',
            4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September',
            10 => 'October', 11 => 'November', 12 => 'December',
        ];

        // Get all accounts that have transactions in the selected month/year
        $accounts = Account::with(['customer', 'transactions' => function ($query) use ($year, $month) {
            $query->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $month);
        }])
        ->whereHas('transactions', function ($query) use ($year, $month) {
            $query->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $month);
        })
        ->get();

        // Build report rows
        $reportRows = $accounts->map(function ($account) {
            $disbursements = $account->transactions
                ->where('type', 'disbursement')
                ->sum('amount');
            $payments = $account->transactions
                ->where('type', 'payment')
                ->sum('amount');

            return [
                'client_name'    => $account->customer->name,
                'account_number' => $account->account_number,
                'disbursements'  => $disbursements,
                'payments'       => $payments,
            ];
        });

        $totalDisbursements = $reportRows->sum('disbursements');
        $totalPayments      = $reportRows->sum('payments');
        $selectedMonthName  = $months[$month];

        $pdf = Pdf::loadView('reports.pdf', compact(
            'year', 'month', 'selectedMonthName',
            'reportRows', 'totalDisbursements', 'totalPayments'
        ))->setPaper('a4', 'landscape');

        $filename = 'report-' . strtolower($selectedMonthName) . '-' . $year . '.pdf';

        return $pdf->download($filename);
    }

    public function reportsIndex()
    {
        $currentYear = now()->year;
        $currentMonth = now()->month;
        $years = range($currentYear - 2, $currentYear + 2);
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March',
            4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September',
            10 => 'October', 11 => 'November', 12 => 'December',
        ];

        return view('reports.index', compact('years', 'months', 'currentYear', 'currentMonth'));
    }

    public function generateReport(Request $request)
    {
        $year  = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $currentYear = now()->year;
        $years = range($currentYear - 2, $currentYear + 2);
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March',
            4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September',
            10 => 'October', 11 => 'November', 12 => 'December',
        ];

        // Get all accounts that have transactions in the selected month/year
        $accounts = Account::with(['customer', 'transactions' => function ($query) use ($year, $month) {
            $query->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $month);
        }])
        ->whereHas('transactions', function ($query) use ($year, $month) {
            $query->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $month);
        })
        ->get();

        // Build report rows
        $reportRows = $accounts->map(function ($account) {
            $disbursements = $account->transactions
                ->where('type', 'disbursement')
                ->sum('amount');
            $payments = $account->transactions
                ->where('type', 'payment')
                ->sum('amount');

            return [
                'client_name'    => $account->customer->name,
                'account_number' => $account->account_number,
                'disbursements'  => $disbursements,
                'payments'       => $payments,
            ];
        });

        $totalDisbursements = $reportRows->sum('disbursements');
        $totalPayments      = $reportRows->sum('payments');
        $selectedMonthName  = $months[$month];

        return view('reports.index', compact(
            'years', 'months', 'currentYear',
            'year', 'month', 'selectedMonthName',
            'reportRows', 'totalDisbursements', 'totalPayments'
        ));
    }
}
