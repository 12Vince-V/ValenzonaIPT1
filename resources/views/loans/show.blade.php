<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            {{ __('Loan Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 p-8">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Loan #</p>
                            <p class="text-lg text-gray-900 font-medium">{{ $loan->loan_number }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Status</p>
                            <p class="text-base font-medium {{ $loan->status === 'borrowed' ? 'text-yellow-700' : ($loan->status === 'returned' ? 'text-green-700' : 'text-red-700') }}">
                                {{ ucfirst($loan->status) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Book</p>
                            <p class="text-base text-gray-700">{{ $loan->book->title }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Author</p>
                            <p class="text-base text-gray-700">{{ $loan->book->author }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Member</p>
                            <p class="text-base text-gray-700">{{ $loan->member->name }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Email</p>
                            <p class="text-base text-gray-700">{{ $loan->member->email }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Loan Date</p>
                            <p class="text-base text-gray-700">{{ $loan->loan_date->format('M d, Y') }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Due Date</p>
                            <p class="text-base text-gray-700">{{ $loan->due_date->format('M d, Y') }}</p>
                        </div>

                        @if($loan->return_date)
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Return Date</p>
                            <p class="text-base text-gray-700">{{ $loan->return_date->format('M d, Y') }}</p>
                        </div>
                        @endif

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Fine Amount</p>
                            <p class="text-base font-medium {{ $loan->fine_amount > 0 ? 'text-red-700' : 'text-gray-700' }}">
                                ${{ number_format($loan->fine_amount, 2) }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-8 border-t border-gray-200 pt-8">
                    <a href="{{ route('loans.index') }}" class="px-4 py-2 border border-gray-300 text-gray-900 hover:bg-gray-50 transition">
                        Back
                    </a>
                    @if($loan->status !== 'returned')
                    <form action="{{ route('loans.return', $loan) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white hover:bg-green-700 transition">
                            Return Book
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
