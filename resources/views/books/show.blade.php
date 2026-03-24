<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            {{ __('Book Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 p-8">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">ISBN</p>
                            <p class="text-lg text-gray-900 font-medium">{{ $book->isbn }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Title</p>
                            <p class="text-lg text-gray-900 font-medium">{{ $book->title }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Author</p>
                            <p class="text-base text-gray-700">{{ $book->author }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Category</p>
                            <p class="text-base text-gray-700">{{ $book->category->name }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Publisher</p>
                            <p class="text-base text-gray-700">{{ $book->publisher ?? '—' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Publication Year</p>
                            <p class="text-base text-gray-700">{{ $book->publication_year ?? '—' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Total Quantity</p>
                            <p class="text-base text-gray-700">{{ $book->quantity }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Available</p>
                            <p class="text-base font-medium {{ $book->available_quantity > 0 ? 'text-green-700' : 'text-red-700' }}">{{ $book->available_quantity }}</p>
                        </div>
                    </div>

                    @if($book->description)
                    <div class="border-t border-gray-200 pt-6">
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Description</p>
                        <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                    </div>
                    @endif
                </div>

                <div class="flex gap-3 mt-8 border-t border-gray-200 pt-8">
                    <a href="{{ route('books.index') }}" class="px-4 py-2 border border-gray-300 text-gray-900 hover:bg-gray-50 transition">
                        Back
                    </a>
                    <a href="{{ route('books.edit', $book) }}" class="px-4 py-2 bg-gray-900 text-white hover:bg-gray-800 transition">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 transition" onclick="return confirm('Delete this book?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">ISBN</label>
                            <p class="mt-1 text-gray-900">{{ $book->isbn }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Title</label>
                            <p class="mt-1 text-gray-900">{{ $book->title }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Author</label>
                            <p class="mt-1 text-gray-900">{{ $book->author }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Category</label>
                            <p class="mt-1 text-gray-900">{{ $book->category->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Publisher</label>
                            <p class="mt-1 text-gray-900">{{ $book->publisher ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Publication Year</label>
                            <p class="mt-1 text-gray-900">{{ $book->publication_year ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Total Quantity</label>
                            <p class="mt-1 text-gray-900">{{ $book->quantity }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Available Quantity</label>
                            <p class="mt-1 text-gray-900">{{ $book->available_quantity }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <p class="mt-1 text-gray-900">{{ $book->description ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">
                            Back
                        </a>
                        <a href="{{ route('books.edit', $book) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
