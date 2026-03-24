<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            {{ __('Create New Loan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 p-8">
                <form method="POST" action="{{ route('loans.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="book_id" class="block text-sm font-medium text-gray-900 mb-2">Book</label>
                            <select name="book_id" id="book_id" required class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-900 transition bg-white">
                                <option value="">Select Book</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}">{{ $book->title }} by {{ $book->author }} ({{ $book->available_quantity }} available)</option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="member_id" class="block text-sm font-medium text-gray-900 mb-2">Member</label>
                            <select name="member_id" id="member_id" required class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-900 transition bg-white">
                                <option value="">Select Member</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->member_id }})</option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="loan_date" class="block text-sm font-medium text-gray-900 mb-2">Loan Date</label>
                                <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}" required
                                    class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-900 transition bg-white">
                                @error('loan_date')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="due_date" class="block text-sm font-medium text-gray-900 mb-2">Due Date</label>
                                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" required
                                    class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-gray-900 transition bg-white">
                                @error('due_date')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <a href="{{ route('loans.index') }}" class="px-4 py-2 border border-gray-300 text-gray-900 hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-gray-900 text-white hover:bg-gray-800 transition">
                            Create Loan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
