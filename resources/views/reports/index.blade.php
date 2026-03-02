<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter Card --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-1">Monthly Transaction Report</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Select a year and month, then click Generate to view the report.</p>

                    <form method="GET" action="{{ route('reports.generate') }}" class="flex flex-wrap items-end gap-4">
                        {{-- Year Dropdown --}}
                        <div class="flex flex-col gap-1">
                            <label for="year" class="text-sm font-medium text-gray-700 dark:text-gray-300">Year</label>
                            <select name="year" id="year"
                                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @foreach ($years as $y)
                                    <option value="{{ $y }}" {{ isset($year) && $year == $y ? 'selected' : ((!isset($year) && $y == $currentYear) ? 'selected' : '') }}>
                                        {{ $y }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Month Dropdown --}}
                        <div class="flex flex-col gap-1">
                            <label for="month" class="text-sm font-medium text-gray-700 dark:text-gray-300">Month</label>
                            <select name="month" id="month"
                                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @foreach ($months as $num => $name)
                                    <option value="{{ $num }}" {{ isset($month) && $month == $num ? 'selected' : ((!isset($month) && $num == $currentMonth) ? 'selected' : '') }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Generate Button --}}
                        <div class="flex flex-col justify-end">
                            <button type="submit"
                                class="px-6 py-2 bg-indigo-600 text-white font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Generate
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Report Table (only shown after Generate is clicked) --}}
            @isset($reportRows)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">

                        {{-- Report Title + Download Button --}}
                        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="text-center sm:text-left">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Monthly Transaction Report</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $selectedMonthName }} {{ $year }}</p>
                            </div>
                            <a href="{{ route('reports.downloadPdf', ['year' => $year, 'month' => $month]) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                </svg>
                                Download PDF
                            </a>
                        </div>

                        @if ($reportRows->isEmpty())
                            <div class="text-center py-10 text-gray-500 dark:text-gray-400">
                                No transactions found for <strong>{{ $selectedMonthName }} {{ $year }}</strong>.
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <thead class="bg-gray-50 dark:bg-gray-900">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-700">
                                                Client Name
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-700">
                                                Account No.
                                            </th>
                                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-700">
                                                Disbursements
                                            </th>
                                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-700">
                                                Payments
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach ($reportRows as $row)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                    {{ $row['client_name'] }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300 font-mono">
                                                    {{ $row['account_number'] }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900 dark:text-gray-100">
                                                    @if ($row['disbursements'] > 0)
                                                        ₱{{ number_format($row['disbursements'], 2) }}
                                                    @else
                                                        <span class="text-gray-400">—</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900 dark:text-gray-100">
                                                    @if ($row['payments'] > 0)
                                                        ₱{{ number_format($row['payments'], 2) }}
                                                    @else
                                                        <span class="text-gray-400">—</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                    {{-- TOTAL Row --}}
                                    <tfoot class="bg-gray-100 dark:bg-gray-900">
                                        <tr class="border-t-2 border-gray-300 dark:border-gray-600">
                                            <td class="px-6 py-4 text-sm font-bold text-gray-800 dark:text-gray-100 uppercase" colspan="2">
                                                TOTAL
                                            </td>
                                            <td class="px-6 py-4 text-sm font-bold text-right text-indigo-700 dark:text-indigo-400">
                                                ₱{{ number_format($totalDisbursements, 2) }}
                                            </td>
                                            <td class="px-6 py-4 text-sm font-bold text-right text-green-700 dark:text-green-400">
                                                ₱{{ number_format($totalPayments, 2) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            {{-- Summary Cards --}}
                            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="bg-indigo-50 dark:bg-indigo-900/30 rounded-lg p-4 text-center">
                                    <p class="text-xs font-medium text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Total Disbursements</p>
                                    <p class="text-2xl font-bold text-indigo-700 dark:text-indigo-300 mt-1">₱{{ number_format($totalDisbursements, 2) }}</p>
                                </div>
                                <div class="bg-green-50 dark:bg-green-900/30 rounded-lg p-4 text-center">
                                    <p class="text-xs font-medium text-green-600 dark:text-green-400 uppercase tracking-wider">Total Payments</p>
                                    <p class="text-2xl font-bold text-green-700 dark:text-green-300 mt-1">₱{{ number_format($totalPayments, 2) }}</p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400 uppercase tracking-wider">Total Accounts</p>
                                    <p class="text-2xl font-bold text-gray-700 dark:text-gray-200 mt-1">{{ $reportRows->count() }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

        </div>
    </div>
</x-app-layout>
