<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white border border-gray-200 p-6">
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Books</div>
                    <div class="mt-3 text-3xl font-light text-gray-900">{{ $totalBooks ?? 0 }}</div>
                    <div class="mt-2 text-xs text-gray-500">{{ $availableBooks ?? 0 }} available</div>
                </div>

                <div class="bg-white border border-gray-200 p-6">
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Active Members</div>
                    <div class="mt-3 text-3xl font-light text-gray-900">{{ $totalMembers ?? 0 }}</div>
                </div>

                <div class="bg-white border border-gray-200 p-6">
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Active Loans</div>
                    <div class="mt-3 text-3xl font-light text-gray-900">{{ $activeLoans ?? 0 }}</div>
                </div>

                <div class="bg-white border border-gray-200 p-6">
                    <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Overdue Loans</div>
                    <div class="mt-3 text-3xl font-light text-red-600">{{ $overdueLoans ?? 0 }}</div>
                </div>
            </div>

            <!-- Recent Loans -->
            <div class="bg-white border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Loans</h3>
                </div>

                @if(isset($recentLoans) && $recentLoans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Loan #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Book</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Member</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Loan Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Due Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($recentLoans as $loan)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loan->loan_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $loan->book->title }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $loan->member->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $loan->loan_date->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $loan->due_date->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="px-2 py-1 text-xs font-medium {{ $loan->status === 'borrowed' ? 'bg-blue-50 text-blue-700' : ($loan->status === 'returned' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700') }}">
                                                {{ ucfirst($loan->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-8 text-center text-gray-500 text-sm">
                        No recent loans
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
