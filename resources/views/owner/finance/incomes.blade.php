<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Income Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Add Manual Income -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6 text-slate-900">
                            <h3 class="text-lg font-bold mb-4">Add Manual Income</h3>
                            <form action="{{ route('finance.incomes.store') }}" method="POST">
                                @csrf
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
                                    <x-text-input id="note" class="block mt-1 w-full" type="text" name="note" :value="old('note')" placeholder="Product sales, tips..." />
                                    <x-input-error :messages="$errors->get('note')" class="mt-2" />
                                </div>
                                <div class="flex justify-end">
                                    <x-primary-button>
                                        {{ __('Add Income') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Income List -->
                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6 text-slate-900">
                            <h3 class="text-lg font-bold mb-4">Income Entries</h3>
                            @if($entries->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-slate-200">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Source</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Amount</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-slate-200">
                                            @foreach($entries as $entry)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                                        {{ $entry->occurred_at->format('M j, Y') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                                        @if($entry->source_type === 'appointment' && $entry->appointment)
                                                            <span class="text-blue-600">Appointment #{{ $entry->appointment->id }}</span>
                                                            <div class="text-xs">{{ Str::limit($entry->note, 30) }}</div>
                                                        @else
                                                            <span class="text-slate-900">Manual</span>
                                                            <div class="text-xs">{{ Str::limit($entry->note, 30) }}</div>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                                                        ₺{{ number_format($entry->amount, 2) }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                        @if($entry->source_type === 'manual')
                                                            <form action="{{ route('finance.incomes.destroy', $entry) }}" method="POST" onsubmit="return confirm('Delete this entry?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs">Delete</button>
                                                            </form>
                                                        @else
                                                            <span class="text-slate-400 text-xs">Auto</span>
                                                        @endif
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
                                <p class="text-slate-500 text-center py-8">No income entries found.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
