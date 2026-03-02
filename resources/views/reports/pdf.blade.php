<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Monthly Transaction Report - {{ $selectedMonthName }} {{ $year }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1a1a1a;
            background: #ffffff;
            padding: 30px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 24px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 16px;
        }

        .header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #1e1b4b;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }

        .header .generated {
            font-size: 10px;
            color: #9ca3af;
            margin-top: 6px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        thead tr {
            background-color: #4f46e5;
            color: #ffffff;
        }

        thead th {
            padding: 10px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        thead th.text-right {
            text-align: right;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tbody td {
            padding: 9px 14px;
            font-size: 12px;
            color: #374151;
        }

        tbody td.text-right {
            text-align: right;
        }

        tbody td.mono {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 11px;
            color: #6b7280;
        }

        tbody td.dash {
            text-align: right;
            color: #9ca3af;
        }

        /* Footer / Total Row */
        tfoot tr {
            background-color: #eef2ff;
            border-top: 2px solid #4f46e5;
        }

        tfoot td {
            padding: 10px 14px;
            font-size: 12px;
            font-weight: bold;
        }

        tfoot td.total-label {
            text-transform: uppercase;
            color: #1e1b4b;
        }

        tfoot td.total-disbursements {
            text-align: right;
            color: #4338ca;
        }

        tfoot td.total-payments {
            text-align: right;
            color: #15803d;
        }

        /* Summary Cards */
        .summary {
            margin-top: 24px;
            display: table;
            width: 100%;
            border-spacing: 10px;
        }

        .summary-card {
            display: table-cell;
            width: 33%;
            padding: 14px;
            border-radius: 6px;
            text-align: center;
        }

        .summary-card.indigo {
            background-color: #eef2ff;
            border: 1px solid #c7d2fe;
        }

        .summary-card.green {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .summary-card.gray {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .summary-card .label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .summary-card.indigo .label { color: #4338ca; }
        .summary-card.green .label  { color: #15803d; }
        .summary-card.gray .label   { color: #6b7280; }

        .summary-card .value {
            font-size: 16px;
            font-weight: bold;
        }

        .summary-card.indigo .value { color: #3730a3; }
        .summary-card.green .value  { color: #166534; }
        .summary-card.gray .value   { color: #374151; }

        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <h1>Monthly Transaction Report</h1>
        <p>{{ $selectedMonthName }} {{ $year }}</p>
        <p class="generated">Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    @if ($reportRows->isEmpty())
        <div class="no-data">
            No transactions found for <strong>{{ $selectedMonthName }} {{ $year }}</strong>.
        </div>
    @else
        {{-- Report Table --}}
        <table>
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Account No.</th>
                    <th class="text-right">Disbursements</th>
                    <th class="text-right">Payments</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportRows as $row)
                    <tr>
                        <td>{{ $row['client_name'] }}</td>
                        <td class="mono">{{ $row['account_number'] }}</td>
                        <td class="{{ $row['disbursements'] > 0 ? 'text-right' : 'dash' }}">
                            @if ($row['disbursements'] > 0)
                                &#8369;{{ number_format($row['disbursements'], 2) }}
                            @else
                                &mdash;
                            @endif
                        </td>
                        <td class="{{ $row['payments'] > 0 ? 'text-right' : 'dash' }}">
                            @if ($row['payments'] > 0)
                                &#8369;{{ number_format($row['payments'], 2) }}
                            @else
                                &mdash;
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td class="total-label" colspan="2">TOTAL</td>
                    <td class="total-disbursements">&#8369;{{ number_format($totalDisbursements, 2) }}</td>
                    <td class="total-payments">&#8369;{{ number_format($totalPayments, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- Summary Cards --}}
        <div class="summary">
            <div class="summary-card indigo">
                <div class="label">Total Disbursements</div>
                <div class="value">&#8369;{{ number_format($totalDisbursements, 2) }}</div>
            </div>
            <div class="summary-card green">
                <div class="label">Total Payments</div>
                <div class="value">&#8369;{{ number_format($totalPayments, 2) }}</div>
            </div>
            <div class="summary-card gray">
                <div class="label">Total Accounts</div>
                <div class="value">{{ $reportRows->count() }}</div>
            </div>
        </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        IPT2 Email Demo &mdash; Confidential Report &mdash; {{ $selectedMonthName }} {{ $year }}
    </div>

</body>
</html>
