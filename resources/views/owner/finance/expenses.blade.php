<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Expense Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Add Expense -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6 text-slate-900">
                            <h3 class="text-lg font-bold mb-4">Add Expense</h3>
                            <form action="{{ route('finance.expenses.store') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <x-input-label for="category" :value="__('Category')" />
                                    <select id="category" name="category" class="block mt-1 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('category')" class="mt-2" />
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="amount" :value="__('Amount (TRY)')" />
                                    <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" name="amount" :value="old('amount')" required />
                                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="occurred_at" :value="__('Date')" />
                                    <x-text-input id="occurred_at" class="block mt-1 w-full" type="date" name="occurred_at" :value="old('occurred_at', now()->format('Y-m-d'))" required />
                                    <x-input-error :messages="$errors->get('occurred_at')" class="mt-2" />
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="note" :value="__('Note (Optional)')" />
                                    <x-text-input id="note" class="block mt-1 w-full" type="text" name="note" :value="old('note')" placeholder="Shop rent, salaries..." />
                                    <x-input-error :messages="$errors->get('note')" class="mt-2" />
                                </div>
                                <div class="flex justify-end">
                                    <x-primary-button>
                                        {{ __('Add Expense') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Expense List -->
                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6 text-slate-900">
                            <h3 class="text-lg font-bold mb-4">Expense Entries</h3>
                            @if($entries->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-slate-200">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Amount</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-slate-200">
                                            @foreach($entries as $entry)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                                        {{ $entry->occurred_at->format('M j, Y') }}
                                                        <div class="text-xs text-slate-500">{{ Str::limit($entry->note, 30) }}</div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                            {{ ucfirst($entry->category) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600">
                                                        task ₺{{ number_format($entry->amount, 2) }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                        <form action="{{ route('finance.expenses.destroy', $entry) }}" method="POST" onsubmit="return confirm('Delete this expense?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-900 text-xs">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-4">
                                    {{ $entries->links() }}
                                </div>
                            @else
                                <p class="text-slate-500 text-center py-8">No expense entries found.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
